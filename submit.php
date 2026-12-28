<?php
function field($key) {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}
function escape($v) {
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$name = field('student');
$usn = strtoupper(field('usn'));
$phone = field('phone');
$email = field('email');
$topic = field('topic');
$choices = ['Web design', 'PHP fundamentals'];
if ($name === '' || strlen($name) > 320 ||
    !preg_match('/^[A-Z0-9]{10}$/D', $usn) ||
    !preg_match('/^[0-9]{10}$/D', $phone) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($topic, $choices, true)) {
    http_response_code(422);
    exit('Invalid application. <a href="index.html">Try again</a>');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Application summary</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <header>Brindavan College of Engineering</header>
  <small>BCSL504 • STUDENT WORKSHOPS</small>
  <h1>Application submitted</h1>
  <p>Your details passed validation. Print a copy for your records.</p>
  <dl>
    <dt>Full name</dt><dd><?= escape($name) ?></dd>
    <dt>USN</dt><dd><?= escape($usn) ?></dd>
    <dt>Mobile number</dt><dd><?= escape($phone) ?></dd>
    <dt>Email</dt><dd><?= escape($email) ?></dd>
    <dt>Workshop</dt><dd><?= escape($topic) ?></dd>
  </dl>
  <button onclick="window.print()">Print summary</button>
  <a href="index.html">New application</a>
</main>
</body>
</html>
