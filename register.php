<?php
require_once 'connection.php';
session_start();

function sanitize_input($data) {
  return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['SUBMIT'])) {

  $fname = sanitize_input($_POST['fname'] ?? '');
  $lname = sanitize_input($_POST['lname'] ?? '');
  $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $password = $_POST['password'] ?? '';

  // ✅ Validation
  if (!$fname || strlen($fname) < 3) {
    $errors[] = 'First name must be at least 3 characters.';
  }

  if (!$lname || strlen($lname) < 3) {
    $errors[] = 'Last name must be at least 3 characters.';
  }

  if (!$email) {
    $errors[] = 'Invalid email address.';
  }

  if (!$password || strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
  }

  if (empty($errors)) {

    // ✅ Check existing email
    $stmt = $conn->prepare('SELECT id FROM userinfo WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $errors[] = 'Email already exists.';
    } else {

      // ✅ Secure insert
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $conn->prepare('INSERT INTO userinfo (firstname, lname, email, password) VALUES (?, ?, ?, ?)');
      $stmt->bind_param('ssss', $fname, $lname, $email, $hashed_password);

      if ($stmt->execute()) {

        $_SESSION['user'] = $fname;

        // ✅ Redirect (prevents form resubmission)
        header('Location: displayfetch.php');
        exit();

      } else {
        $errors[] = 'Registration failed. Please try again.';
      }
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f7fa;
      font-family: Arial, sans-serif;
    }

    form {
      width: 400px;
      margin: 80px auto;
      padding: 25px;
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      color: #555;
      font-weight: 500;
    }

    input.form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    input.form-control:focus {
      border-color: #0d6efd;
      box-shadow: none;
    }

    button {
      width: 100%;
      margin-top: 10px;
      border-radius: 8px;
    }

    .form-check-label {
      color: #555;
    }

    .text-danger {
      font-size: 14px;
    }
  </style>
</head>

<body>

<form method="POST" action="" autocomplete="off">
  <h3><b>REGISTRATION FORM</b></h3>

  <?php if (!empty($errors)): ?>
    <div class="text-danger mb-2">
      <?php foreach ($errors as $error) echo $error . '<br>'; ?>
    </div>
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text" class="form-control" name="fname" required
           value="<?= !empty($errors) ? htmlspecialchars($fname) : '' ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text" class="form-control" name="lname" required
           value="<?= !empty($errors) ? htmlspecialchars($lname) : '' ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Email Id</label>
    <input type="email" class="form-control" name="email" autocomplete="off" required
           value="<?= !empty($errors) ? htmlspecialchars($email) : '' ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" required>
  </div>

  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="check">
    <label class="form-check-label" for="check">Check me out</label>
  </div>

  <button type="submit" class="btn btn-primary" name="SUBMIT">Submit</button>
</form>

</body>
</html>