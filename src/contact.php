<?php

declare(strict_types=1);

/** Get the form values as text, without spaces at the start or end. */
function contactValues(array $input): array
{
    $values = [];

    foreach (['name', 'email', 'message'] as $field) {
        $value = $input[$field] ?? '';
        $values[$field] = is_string($value) ? trim($value) : '';
    }

    return $values;
}

/**
 * Check the contact form values.
 *
 * @return array<string, string> Error messages by field name. Empty when everything is valid.
 */
function validateContact(array $input): array
{
    $values = contactValues($input);
    $errors = [];

    if ($values['name'] === '') {
        $errors['name'] = 'Enter your name.';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'Enter your email address.';
    } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a full email address, like name@example.com.';
    }

    if ($values['message'] === '') {
        $errors['message'] = 'Enter your message.';
    }

    return $errors;
}
