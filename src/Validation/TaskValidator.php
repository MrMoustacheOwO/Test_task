<?php

class TaskValidator
{
    private const ALLOWED_STATUSES = ['new', 'in_progress', 'done'];

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Title is required';
        } elseif (strlen($data['title']) > 255) {
            $errors['title'] = 'Title must be less than 255 characters';
        }

        if (isset($data['status']) && !in_array($data['status'], self::ALLOWED_STATUSES)) {
            $errors['status'] = 'Invalid status value';
        }

        return $errors;
    }
}
