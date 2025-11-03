<?php
$db = mysqli_connect('localhost', 'root', '', 'wp_prac_users');
if (!$db) { die('DB connection failed'); }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($db, $_POST['name'] ?? '');
  $email = mysqli_real_escape_string($db, $_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($name && $email && $password) {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    if (mysqli_query($db, "INSERT INTO users (name, email, password_hash) VALUES ('$name', '$email', '$hash')")) {
      $msg = 'Registration successful!';
    } else {
      $msg = 'Error: email may already exist.';
    }
  } else { $msg = 'All fields required.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PHP Registration</title>
  <style> body{font-family:Arial, sans-serif; margin:16px;} form{max-width:520px;} .msg{color:#2563eb;} </style>
</head>
<body>
  <h1>Register</h1>
  <?php if ($msg): ?><p class="msg"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <form method="post">
    <label>Name<br /><input name="name" required /></label><br /><br />
    <label>Email<br /><input type="email" name="email" required /></label><br /><br />
    <label>Password<br /><input type="password" name="password" required /></label><br /><br />
    <button type="submit">Sign Up</button>
  </form>
</body>
</html>

<!--
Viva Q&A (PHP Registration + MySQL)
1) Password storage?
   - password_hash/password_verify
   - Never store plain text
   - Strong cost settings
2) Unique email?
   - DB unique index
   - Catch duplicate errors
   - Show friendly feedback
3) Validation?
   - Required fields
   - Email format
   - Min password length
4) SQL injection?
   - Prepared statements
   - Escape as needed
   - Least privilege user
5) Sessions after register?
   - Auto-login optional
   - Regenerate session id
   - Store minimal session data
6) CSRF protection?
   - Token per form
   - Validate on submit
   - Rotate/expire tokens
7) Error handling?
   - Don’t reveal SQL errors
   - Log server-side
   - Clear user messages
8) Email verification?
   - Send verification link
   - Token with expiry
   - Activate on click
9) Internationalization?
   - UTF-8 everything
   - Localize messages
   - RTL support as needed
10) Privacy and GDPR?
   - Data minimization
   - Consent and retention
   - Secure transport/storage
-->

<!--
Connection Steps (PHP Registration + MySQL)
1) Install MySQL and PHP.
2) Create DB and table:
   - Run: mysql -u root -p < practicals/36_php_registration_mysql.sql
3) Configure DB credentials:
   - In this file: mysqli_connect('localhost','root','', 'wp_prac_users')
   - Adjust user/password/host for your setup
4) Start PHP server at repo root:
   - php -S localhost:8000
5) Open registration page:
   - http://localhost:8000/practicals/36_php_registration_mysql.php
6) Test registration and check DB:
   - SELECT * FROM users; to verify inserted rows
-->


