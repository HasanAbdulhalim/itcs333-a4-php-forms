<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';
$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    if(!validate_required($name) || !validate_length($name, 2, 60)) {
        $errors['name'] = 'Name is required and must be between 2 and 60 characters.';
    }

    if(!validate_email($email)) {
        $errors['email'] = 'Email is required and must be a valid email address.';
    }

    if(!validate_required($message) || !validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message is required and must be between 10 and 1000 characters.';
    }

    if(empty($errors)) {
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
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <form method="post" action="index.php">
    <?php if (!empty($errors['name'])): ?>
      <p><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></label><br>
    <?php if (!empty($errors['email'])): ?>
      <p><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"></label><br>
    <?php if (!empty($errors['message'])): ?>
      <p><?php echo htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <label>Message <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea></label><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
