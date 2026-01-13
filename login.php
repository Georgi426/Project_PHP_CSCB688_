<?php

session_start();

$user_file = 'users.txt';
$error = '';
$success = '';


if (!file_exists($user_file)) {

    file_put_contents($user_file, "admin|1234|admin\n");
}


if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    $users = file($user_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $found = false;

    foreach ($users as $line) {

        list($stored_user, $stored_pass, $role) = explode('|', $line);

        if ($stored_user === $user && $stored_pass === $pass) {

            $_SESSION['user'] = $user;
            $_SESSION['role'] = trim($role);

            header("Location: index.php");
            exit();
        } elseif ($stored_user === $user) {
            $error = "Грешна парола!";
            $found = true;
            break;
        }
    }


    if (!$found && empty($error)) {
        $error = "Потребителят не е намерен.";
    }
}


if (isset($_POST['register'])) {
    $user = trim($_POST['reg_username']);
    $pass = trim($_POST['reg_password']);

    if (empty($user) || empty($pass)) {
        $error = "Моля попълнете всички полета.";
    } else {

        $users = file($user_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $exists = false;
        foreach ($users as $line) {
            list($stored_user, $stored_pass, $role) = explode('|', $line);
            if ($stored_user === $user) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Потребителското име е заето.";
        } else {

            $new_line = "$user|$pass|user" . PHP_EOL;

            file_put_contents($user_file, $new_line, FILE_APPEND);

            $success = "Регистрацията успешна! Моля влезте.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход / Регистрация</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="login-container">
        <span class="brand">G_RAW.com</span>


        <?php if ($error): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-box"><?php echo $success; ?></div>
        <?php endif; ?>

        <div id="login-form" class="form-section active">
            <h3 style="color:#fff; margin-bottom:15px; text-align:center;">Вход</h3>
            <form method="POST">
                <div class="input-group">
                    <label>Потребител</label>
                    <input type="text" name="username" required>
                </div>

                <div class="input-group">
                    <label>Парола</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" name="login" class="btn-login">Влез</button>
            </form>
            <div style="text-align:center;">
                <button class="toggle-btn" onclick="toggleForms()">Нямаш акаунт? Регистрирай се</button>
            </div>
        </div>


        <div id="register-form" class="form-section">
            <h3 style="color:#fff; margin-bottom:15px; text-align:center;">Регистрация</h3>
            <form method="POST">
                <div class="input-group">
                    <label>Нов Потребител</label>
                    <input type="text" name="reg_username" required>
                </div>

                <div class="input-group">
                    <label>Нова Парола</label>
                    <input type="password" name="reg_password" required>
                </div>

                <button type="submit" name="register" class="btn-login" style="background-color: #444;">Създай акаунт</button>
            </form>
            <div style="text-align:center;">
                <button class="toggle-btn" onclick="toggleForms()">Вече имаш акаунт? Влез</button>
            </div>
        </div>

    </div>


    <script>
        function toggleForms() {
            const loginForm = document.getElementById('login-form');
            const regForm = document.getElementById('register-form');

            if (loginForm.classList.contains('active')) {
                loginForm.classList.remove('active');
                regForm.classList.add('active');
            } else {
                regForm.classList.remove('active');
                loginForm.classList.add('active');
            }
        }
    </script>

</body>

</html>