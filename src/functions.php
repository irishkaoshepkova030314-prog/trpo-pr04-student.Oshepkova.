<?php
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function loadEmployees(string $filePath): array {
    $employees = [];
    if (!file_exists($filePath)) return $employees;

    $handle = fopen($filePath, 'r');
    if ($handle === false) return $employees;

    $headers = fgetcsv($handle, 0, ';', '"', '\\');
    if ($headers === false) { fclose($handle); return $employees; }

    while (($row = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
        if (count($row) === count($headers)) {
            $employees[] = array_combine($headers, $row);
        }
    }
    fclose($handle);
    return $employees;
}

function validateEmployeeData(array $data): array {
    $errors = [];

    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $department = trim($data['department'] ?? '');
    $experience = trim($data['experience'] ?? '');

    if ($name === '') {
        $errors['name'] = 'Укажите ФИО сотрудника.';
    } elseif (mb_strlen($name) < 3) {
        $errors['name'] = 'ФИО должно быть не короче 3 символов.';
    }

    if ($email === '') {
        $errors['email'] = 'Укажите email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Некорректный формат email.';
    }

    if ($department === '') {
        $errors['department'] = 'Укажите отдел.';
    }

    if ($experience === '') {
        $errors['experience'] = 'Укажите опыт работы.';
    } elseif (!is_numeric($experience)) {
        $errors['experience'] = 'Опыт должен быть числом.';
    } elseif ((int)$experience < 0 || (int)$experience > 50) {
        $errors['experience'] = 'Опыт должен быть от 0 до 50 лет.';
    }

    return $errors;
}