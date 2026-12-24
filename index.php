<?php
$courses = ["Computer Science", "Electronics", "Mechanical", "Civil"];
$genders = ["Female", "Male", "Other"];
$data = [];
foreach (["name", "email", "phone", "dob", "gender", "course", "address"] as $f) {
    $v = $_POST[$f] ?? "";
    $data[$f] = is_string($v) ? trim($v) : "";
}
$errors = [];
$submitted = $_SERVER["REQUEST_METHOD"] === "POST";

// Server-side validation (works even if JavaScript is turned off)
if ($submitted) {
    if (strlen($data["name"]) < 3) $errors[] = "Enter your full name (at least 3 characters).";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[6-9]\d{9}$/', $data["phone"])) $errors[] = "Enter a 10-digit mobile number.";
    if ($data["dob"] === "" || $data["dob"] > date("Y-m-d")) $errors[] = "Enter a valid date of birth.";
    if (!in_array($data["gender"], $genders)) $errors[] = "Choose a gender.";
    if (!in_array($data["course"], $courses)) $errors[] = "Choose a course.";
    if ($data["address"] === "") $errors[] = "Enter your address.";
    if (!isset($_POST["agree"])) $errors[] = "Accept the declaration.";
}

// Escape output to prevent cross-site scripting
function e($s) { return htmlspecialchars($s, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($submitted && !$errors): ?>
  <h1>Registration received</h1>
  <table>
    <tr><th>Full name</th><td><?= e($data["name"]) ?></td></tr>
    <tr><th>Email</th><td><?= e($data["email"]) ?></td></tr>
    <tr><th>Mobile</th><td><?= e($data["phone"]) ?></td></tr>
    <tr><th>Date of birth</th><td><?= e(date("d M Y", strtotime($data["dob"]))) ?></td></tr>
    <tr><th>Gender</th><td><?= e($data["gender"]) ?></td></tr>
    <tr><th>Course</th><td><?= e($data["course"]) ?></td></tr>
    <tr><th>Address</th><td><?= nl2br(e($data["address"])) ?></td></tr>
  </table>
  <p><a href="index.php">Register another student</a></p>
<?php else: ?>
  <h1>Student registration</h1>
  <p id="errors" class="error"><?= implode("<br>", array_map("e", $errors)) ?></p>
  <form id="regForm" method="post" action="index.php">
    <label for="name">Full name</label>
    <input id="name" name="name" value="<?= e($data["name"]) ?>" required>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($data["email"]) ?>" required>
    <label for="phone">Mobile number</label>
    <input type="tel" id="phone" name="phone" value="<?= e($data["phone"]) ?>" required>
    <label for="dob">Date of birth</label>
    <input type="date" id="dob" name="dob" value="<?= e($data["dob"]) ?>" required>
    <fieldset>
      <legend>Gender</legend>
      <?php foreach ($genders as $g): ?>
        <label><input type="radio" name="gender" value="<?= $g ?>" <?= $data["gender"] === $g ? "checked" : "" ?> required> <?= $g ?></label>
      <?php endforeach; ?>
    </fieldset>
    <label for="course">Course</label>
    <select id="course" name="course" required>
      <option value="">Select a course</option>
      <?php foreach ($courses as $c): ?>
        <option <?= $data["course"] === $c ? "selected" : "" ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
    <label for="address">Address</label>
    <textarea id="address" name="address" rows="3" required><?= e($data["address"]) ?></textarea>
    <label class="check"><input type="checkbox" name="agree" required> The details above are correct.</label><br>
    <button type="submit">Submit registration</button>
    <button type="button" id="clear">Clear form</button>
  </form>
<?php endif; ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
