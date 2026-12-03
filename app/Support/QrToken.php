<?php

namespace App\Support;

use App\Models\Lesson;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Одноразовый «живой» QR: код меняется каждые N секунд,
 * поэтому фото QR, пересланное в чат, быстро перестаёт работать.
 */
class QrToken
{
    public static function period(): int
    {
        return (int) config('attendance.qr_rotate_seconds', 10);
    }

    public static function window(?int $time = null): int
    {
        return intdiv($time ?? time(), self::period());
    }

    public static function make(Lesson $lesson, int $window): string
    {
        $sig = substr(hash_hmac('sha256', "qr:{$lesson->id}:{$window}", config('app.key')), 0, 20);

        return "{$window}.{$sig}";
    }

    /** Принимаем текущий и предыдущий код (на сканирование 10–20 секунд). */
    public static function valid(Lesson $lesson, ?string $token): bool
    {
        $window = (int) explode('.', (string) $token)[0];
        $now = self::window();
        if ($window !== $now && $window !== $now - 1) {
            return false;
        }

        return hash_equals(self::make($lesson, $window), (string) $token);
    }

    public static function url(Lesson $lesson): string
    {
        return self::baseUrl().'/scan/'.$lesson->id.'?t='.urlencode(self::make($lesson, self::window()));
    }

    /**
     * Адрес сайта, который зашивается в QR. По умолчанию APP_URL из .env
     * (например, https://attendance.college.kz). ATTENDANCE_PUBLIC_URL позволяет задать другой.
     */
    public static function baseUrl(): string
    {
        return rtrim(config('attendance.public_url') ?: config('app.url'), '/');
    }

    public static function svg(string $text): string
    {
        $renderer = new ImageRenderer(new RendererStyle(480, 2), new SvgImageBackEnd);

        return (new Writer($renderer))->writeString($text);
    }

    /** Данные для экранов, которые раз в секунду спрашивают сервер. */
    public static function liveState(Lesson $lesson): array
    {
        $now = microtime(true);

        return [
            'open' => $lesson->isOpen(),
            'window' => self::window(),
            'period' => self::period(),
            'left' => self::period() - fmod($now, self::period()),
            'qr' => $lesson->isOpen() ? self::svg(self::url($lesson)) : null,
        ];
    }
}
