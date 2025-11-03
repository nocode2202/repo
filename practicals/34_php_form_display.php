<?php
// Simple feedback form and display
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars($_POST['name'] ?? '');
  $comment = htmlspecialchars($_POST['comment'] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PHP Feedback</title>
  <style> body { font-family: Arial, sans-serif; margin: 16px; } form { max-width: 520px; } .card{border:1px solid #e5e7eb; padding:16px; border-radius:10px;}</style>
</head>
<body>
  <h1>Feedback</h1>
  <form class="card" method="post">
    <label>Name<br /><input name="name" required /></label><br /><br />
    <label>Comment<br /><textarea name="comment" required></textarea></label><br /><br />
    <button type="submit">Submit</button>
  </form>
  <?php if (!empty($name) && !empty($comment)): ?>
    <h2>Submitted</h2>
    <ul>
      <li><strong>Name:</strong> <?= $name ?></li>
      <li><strong>Comment:</strong> <?= $comment ?></li>
    </ul>
  <?php endif; ?>
</body>
</html>

<!--
Viva Q&A (PHP Form Display)
1) Why htmlspecialchars?
   - Prevent XSS in output
   - Escapes HTML entities
   - Always escape untrusted data
2) GET vs POST?
   - GET in URL, cacheable
   - POST in body, for changes
   - Use POST for forms with data
3) Server-side validation?
   - Re-check required fields
   - Sanitize and normalize
   - Return helpful errors
4) CSRF protection?
   - Use CSRF token
   - Validate on submit
   - Regenerate per session
5) Input filtering?
   - filter_input/filter_var
   - Validate email/ints
   - Custom rules as needed
6) Sessions usage?
   - Store flash messages
   - Persist user state
   - Start with session_start()
7) Encoding & charset?
   - UTF-8 meta & headers
   - Avoid mojibake
   - Consistent DB collation
8) Error handling?
   - Try/catch around risky ops
   - Log server-side
   - Don’t expose stack traces
9) File uploads?
   - Use $_FILES safely
   - Validate type/size
   - Store outside webroot
10) Deployment basics?
   - Disable display_errors
   - Use env config
   - HTTPS everywhere
-->
