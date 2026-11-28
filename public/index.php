<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (array_keys($values) as $field) {
        $value = $_POST[$field] ?? '';
        $values[$field] = is_string($value) ? $value : '';
    }

    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length(trim($values['name']), 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_email(trim($values['email']))) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length(trim($values['message']), 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if ($errors === []) {
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php">
    <p>
      <label for="name">Name</label>
      <input id="name" type="text" name="name" value="<?= escape_html($values['name']) ?>"<?php if (isset($errors['name'])): ?> aria-invalid="true" aria-describedby="name-error"<?php endif; ?>>
      <?php if (isset($errors['name'])): ?>
        <span id="name-error"><?= escape_html($errors['name']) ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="<?= escape_html($values['email']) ?>"<?php if (isset($errors['email'])): ?> aria-invalid="true" aria-describedby="email-error"<?php endif; ?>>
      <?php if (isset($errors['email'])): ?>
        <span id="email-error"><?= escape_html($errors['email']) ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label for="message">Message</label>
      <textarea id="message" name="message"<?php if (isset($errors['message'])): ?> aria-invalid="true" aria-describedby="message-error"<?php endif; ?>><?= escape_html($values['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <span id="message-error"><?= escape_html($errors['message']) ?></span>
      <?php endif; ?>
    </p>
    <button type="submit">Send</button>
  </form>
</body>
</html>
