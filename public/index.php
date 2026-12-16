<?php
require_once __DIR__ . '/../src/functions.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);

$appVersion = "1.0.0";
$currentDate = date('d.m.Y H:i');
$departments = ['Разработка', 'Аналитика', 'Тестирование', 'Поддержка'];

$errors = [];
$oldValues = ['name' => '', 'email' => '', 'department' => '', 'experience' => ''];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldValues['name'] = trim($_POST['name'] ?? '');
    $oldValues['email'] = trim($_POST['email'] ?? '');
    $oldValues['department'] = trim($_POST['department'] ?? '');
    $oldValues['experience'] = trim($_POST['experience'] ?? '');

    $errors = validateEmployeeData($_POST);

    if (empty($errors)) {
        $successMessage = 'Заявка сотрудника успешно прошла валидацию!';
    }
}

$allEmployees = loadEmployees(__DIR__ . '/../dataset/employees.csv');

$filterDept = trim($_GET['department'] ?? '');
$filteredEmployees = $allEmployees;
if ($filterDept !== '') {
    $filteredEmployees = array_filter($allEmployees, function ($emp) use ($filterDept) {
        return ($emp['department'] ?? '') === $filterDept;
    });
}
$totalEmployees = count($filteredEmployees);
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Заявка сотрудника — PHP</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f5f7fb; color: #1f2937; margin: 0; padding: 2rem; line-height: 1.5; }
    .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .meta { color: #667085; font-size: 0.9rem; margin-bottom: 1.5rem; }
    .error-list { background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
    .success { background: #dcfce7; color: #15803d; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
    .form-group { margin-bottom: 1rem; }
    label { display: block; font-weight: 600; margin-bottom: 0.3rem; }
    input, select { width: 100%; max-width: 400px; padding: 0.6rem; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; }
    .field-error { color: #b91c1c; font-size: 0.85rem; margin-top: 0.25rem; }
    input.invalid { border-color: #b91c1c; }
    button { background: #315efb; color: #fff; border: 0; padding: 0.7rem 1.4rem; border-radius: 6px; cursor: pointer; font: inherit; }
    table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
    th, td { border-bottom: 1px solid #e5e7eb; padding: 0.6rem; text-align: left; }
    th { background: #eef2fb; }
  </style>
</head>
<body>
<div class="container">
  <h1>Заявка сотрудника</h1>
  <p class="meta">Версия приложения: <?= e($appVersion) ?> | Текущая дата: <?= e($currentDate) ?></p>

  <?php if ($successMessage !== ''): ?>
    <div class="success"><?= e($successMessage) ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="error-list">
      <strong>Исправьте ошибки:</strong>
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="form-group">
      <label for="name">ФИО сотрудника</label>
      <input type="text" id="name" name="name" value="<?= e($oldValues['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
      <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="text" id="email" name="email" value="<?= e($oldValues['email']) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
      <?php if (isset($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="department">Отдел</label>
      <select id="department" name="department">
        <option value="">— выберите —</option>
        <?php foreach ($departments as $dept): ?>
          <option value="<?= e($dept) ?>" <?= $oldValues['department'] === $dept ? 'selected' : '' ?>><?= e($dept) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['department'])): ?><div class="field-error"><?= e($errors['department']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="experience">Опыт работы (лет, от 0 до 50)</label>
      <input type="text" id="experience" name="experience" value="<?= e($oldValues['experience']) ?>" class="<?= isset($errors['experience']) ? 'invalid' : '' ?>">
      <?php if (isset($errors['experience'])): ?><div class="field-error"><?= e($errors['experience']) ?></div><?php endif; ?>
    </div>

    <button type="submit">Отправить заявку</button>
  </form>

  <hr style="margin: 2rem 0;">

  <form method="get" action="">
    <label for="filterDept">Фильтр по отделу:</label>
    <select id="filterDept" name="department">
      <option value="">Все отделы</option>
      <?php foreach ($departments as $dept): ?>
        <option value="<?= e($dept) ?>" <?= $filterDept === $dept ? 'selected' : '' ?>><?= e($dept) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Применить</button>
  </form>

  <h2>Сотрудники (<?= (int)$totalEmployees ?>)</h2>
  <?php if (empty($filteredEmployees)): ?>
    <p>Сотрудники не найдены.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>ФИО</th>
          <th>Отдел</th>
          <th>Опыт (лет)</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($filteredEmployees as $emp): ?>
          <tr>
            <td><?= e($emp['id'] ?? '') ?></td>
            <td><?= e($emp['name'] ?? '') ?></td>
            <td><?= e($emp['department'] ?? '') ?></td>
            <td><?= e($emp['experience'] ?? '') ?></td>
            <td><?= e($emp['email'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>