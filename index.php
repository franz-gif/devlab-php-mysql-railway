<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $course = trim($_POST['course'] ?? '');
    if ($name !== '' && $course !== '') {
        $stmt = $pdo->prepare('INSERT INTO students (name, course) VALUES (?, ?)');
        $stmt->execute([$name, $course]);
    }
    header('Location: /');
    exit;
}

$students = $pdo->query('SELECT id, name, course FROM students ORDER BY id DESC')->fetchAll();
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Records</title>
<style>
  body{font-family:system-ui,sans-serif;max-width:640px;margin:40px auto;padding:0 16px;background:#f6f7fb;color:#1d2433}
  h1{margin-bottom:4px} .sub{color:#667;margin-top:0}
  form{display:flex;gap:8px;flex-wrap:wrap;margin:20px 0}
  input{flex:1;min-width:140px;padding:10px;border:1px solid #ccd;border-radius:8px}
  button{padding:10px 18px;border:0;border-radius:8px;background:#7c3aed;color:#fff;font-weight:600}
  table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden}
  th,td{padding:10px;border-bottom:1px solid #eee;text-align:left} th{background:#efeafd}
</style>
</head>
<body>
<h1>🎓 Student Records</h1>
<p class="sub">PHP + MySQL sa Railway · sample data lang</p>
<form method="post">
  <input name="name" placeholder="Pangalan" required>
  <input name="course" placeholder="Course" required>
  <button type="submit">Add</button>
</form>
<table>
  <tr><th>ID</th><th>Name</th><th>Course</th></tr>
  <?php foreach ($students as $s): ?>
  <tr><td><?= e($s['id']) ?></td><td><?= e($s['name']) ?></td><td><?= e($s['course']) ?></td></tr>
  <?php endforeach; ?>
</table>
</body>
</html>
