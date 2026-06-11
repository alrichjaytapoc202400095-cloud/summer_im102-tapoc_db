<?php
require_once 'config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = $conn->real_escape_string(trim($_POST['name'] ?? ''));
  $course  = $conn->real_escape_string(trim($_POST['course'] ?? ''));
  $year    = (int)($_POST['year'] ?? 0);
  $email   = $conn->real_escape_string(trim($_POST['email'] ?? ''));
  $phone   = $conn->real_escape_string(trim($_POST['phone'] ?? ''));
  $address = $conn->real_escape_string(trim($_POST['address'] ?? ''));

  if (empty($name) || empty($course) || empty($year)) {
    $message = '<p style="color:red;">All fields are required.</p>';
  } else {
    $sql = "INSERT INTO students (name, course, year, email, phone, address) VALUES ('$name', '$course', '$year', '$email', '$phone', '$address')";

    if ($conn->query($sql)) {
      header('Location: index.php');
      exit;
    } else {
      $message = '<p style="color:red;">Error: ' . $conn->error . '</p>';
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
 <title>Add Student</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background:#f5f5f5; }
    .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
    label { display: block; margin: 12px 0 6px; font-weight: bold; }
    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }
    .row { display:flex; gap:10px; }
    .row .col { flex:1; }
    button {
      margin-top: 15px;
      padding: 12px 30px;
      background: #4CAF50;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 1em;
    }
    button:hover { background: #45a049; }
    .cancel {
      display: inline-block;
      margin-left: 10px;
      color: #666;
      text-decoration: none;
    }
  </style>
</head>
<body>
 <div class="container">
 <h1>Add New Student</h1>
 
  <?= $message ?>

  <form method="POST">
    <label for="name">Full Name</label>
    <input id="name" type="text" name="name" required placeholder="e.g. Juan Dela Cruz">

    <label for="course">Course</label>
    <select id="course" name="course" required>
      <option value="">-- Select Course --</option>
      <option value="BSIT">BSIT</option>
      <option value="BSCS">BSCS</option>
    </select>

    <div class="row">
      <div class="col">
        <label for="year">Year Level</label>
        <input id="year" type="number" name="year" min="1" max="5" required placeholder="1-5">
      </div>
      <div class="col">
        <label for="phone">Phone Number</label>
        <input id="phone" type="text" name="phone" required placeholder="e.g. 09171234567">
      </div>
    </div>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" required placeholder="e.g. juan@example.com">

    <label for="address">Address</label>
    <input id="address" type="text" name="address" required placeholder="e.g. 1123 City, Province">

    <button type="submit">Add Student</button>
    <a href="index.php" class="cancel">Cancel</a>
  </form>
 </div>
</body>
</html>