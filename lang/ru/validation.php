<?php

return [
    'required' => 'Поле «:attribute» обязательно.',
    'required_without' => 'Заполните поле «:attribute».',
    'email' => 'Укажите правильную почту.',
    'unique' => 'Такая почта уже зарегистрирована.',
    'confirmed' => 'Пароли не совпадают.',
    'file' => 'Нужно прикрепить файл.',
    'uploaded' => 'Файл не загрузился (возможно, он слишком большой).',
    'string' => 'Поле «:attribute» должно быть текстом.',
    'min' => ['string' => 'Поле «:attribute» должно быть не короче :min символов.', 'file' => 'Файл слишком маленький.'],
    'max' => ['string' => 'Поле «:attribute» должно быть не длиннее :max символов.', 'file' => 'Файл должен быть не больше :max КБ.'],
    'attributes' => [
        'name' => 'ФИО', 'email' => 'Почта', 'password' => 'Пароль', 'group_name' => 'Группа',
        'title' => 'Предмет', 'assignment_text' => 'Задание', 'assignment_file' => 'Файл задания',
        'answer' => 'Ответ', 'file' => 'Файл', 'grade' => 'Оценка', 'teacher_comment' => 'Комментарий',
    ],
];
