<?php
// Minimal PHP + MySQL CRUD (procedural for simplicity)
$db = mysqli_connect('localhost', 'root', '', 'wp_prac_blog');
if (!$db) { die('DB connection failed'); }

// Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {
  $title = mysqli_real_escape_string($db, $_POST['title']);
  $content = mysqli_real_escape_string($db, $_POST['content']);
  mysqli_query($db, "INSERT INTO posts (title, content) VALUES ('$title', '$content')");
  header('Location: 35_php_mysql_crud.php');
  exit;
}

// Delete
if (isset($_GET['delete'])) {
  $id = (int) $_GET['delete'];
  mysqli_query($db, "DELETE FROM posts WHERE id=$id");
  header('Location: 35_php_mysql_crud.php');
  exit;
}

$res = mysqli_query($db, 'SELECT * FROM posts ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PHP MySQL CRUD - Posts</title>
  <style> body{font-family:Arial, sans-serif; margin:16px;} .card{border:1px solid #e5e7eb; padding:16px; border-radius:10px; margin-bottom:10px;} </style>
</head>
<body>
  <h1>Posts</h1>
  <form class="card" method="post">
    <input name="title" placeholder="Title" required /><br /><br />
    <textarea name="content" placeholder="Content" required></textarea><br /><br />
    <button type="submit">Add Post</button>
  </form>
  <?php while ($row = mysqli_fetch_assoc($res)): ?>
    <div class="card">
      <h3><?= htmlspecialchars($row['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
      <small><?= $row['created_at'] ?></small>
      <div><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></div>
    </div>
  <?php endwhile; ?>
</body>
</html>

<!--
Viva Q&A (PHP + MySQL CRUD)
1) SQL injection prevention?
   - Use prepared statements
   - Escape inputs if needed
   - Least privilege DB user
2) Why redirect after POST?
   - PRG pattern (Post/Redirect/Get)
   - Prevent duplicate submits
   - Better UX on refresh
3) Error handling?
   - Check query results
   - Log server-side
   - Show friendly messages
4) Schema design basics?
   - Proper types and indexes
   - Auto-increment id
   - Timestamps
5) Character sets?
   - UTF-8 for DB and PHP
   - Consistent collation
   - Avoid encoding bugs
6) Pagination?
   - LIMIT/OFFSET
   - Index for order by
   - Show total count
7) Security of actions?
   - CSRF tokens for deletes
   - Confirm destructive ops
   - AuthZ checks
8) Data validation?
   - Server-side validation
   - Length limits
   - Sanitize output
9) Migrations?
   - Versioned schema changes
   - Backup before alter
   - Reproducible setup
10) Deployment config?
   - Env-based credentials
   - Separate dev/prod DBs
   - Backups and monitoring
-->

<!--
Connection Steps (PHP + MySQL CRUD)
1) Install MySQL and PHP.
2) Create DB and table:
   - Run: mysql -u root -p < practicals/35_php_mysql_crud.sql
3) Update credentials if needed:
   - In this file: mysqli_connect('localhost','root','', 'wp_prac_blog')
   - Change user/password/host accordingly
4) Start PHP server at repo root:
   - php -S localhost:8000
5) Open app:
   - http://localhost:8000/practicals/35_php_mysql_crud.php
6) Verify CRUD works:
   - Create a post, refresh, delete
-->


