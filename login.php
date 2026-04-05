<?php
require_once 'connection.php';
session_start();

// ==============================
// ✅ AUTO LOGIN USING COOKIE
// ==============================
if (!isset($_SESSION['user']) && isset($_COOKIE['rememberme'])) {

    $token = $_COOKIE['rememberme'];

    $stmt = $conn->prepare('SELECT id, firstname FROM userinfo WHERE remember_token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $firstname);
        $stmt->fetch();

        $_SESSION['user'] = $firstname;
        $_SESSION['user_id'] = $id;

        header('Location: displayfetch.php');
        exit();
    }

    $stmt->close();
}

// ==============================
// ✅ LOGIN LOGIC
// ==============================
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $errors[] = 'Invalid email address.';
    }

    if (!$password) {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {

        $stmt = $conn->prepare('SELECT id, firstname, password FROM userinfo WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $stmt->bind_result($id, $firstname, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {

                // ✅ SESSION SET
                $_SESSION['user'] = $firstname;
                $_SESSION['user_id'] = $id;

                // ==============================
                // ✅ REMEMBER ME FUNCTIONALITY
                // ==============================
                if (isset($_POST['remember'])) {

                    $token = bin2hex(random_bytes(32));

                    setcookie(
                        'rememberme',
                        $token,
                        time() + (86400 * 30), // 30 days
                        '/',
                        '',
                        false, // set true if using HTTPS
                        true   // HttpOnly
                    );

                    $update = $conn->prepare('UPDATE userinfo SET remember_token = ? WHERE id = ?');
                    $update->bind_param('si', $token, $id);
                    $update->execute();
                    $update->close();
                }

                header('Location: displayfetch.php');
                exit();

            } else {
                $errors[] = 'Incorrect password.';
            }

        } else {
            $errors[] = 'No user found with this email.';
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
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    
</head>
<body>

<form method="POST" action="">
    <h3><b>LOGIN</b></h3>

    <?php if (!empty($errors)): ?>
        <div class="text-danger mb-2">
            <?php foreach ($errors as $error) echo $error . '<br>'; ?>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Email Id</label>
        <input type="email" class="form-control" name="email" required
               value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" name="remember" id="rememberme">
        <label class="form-check-label" for="rememberme">Remember me</label>
    </div>

    <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
</form>

</body>
</html>