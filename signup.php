<?php

include 'connect.php';
include 'header.php';

echo '<h3>Sign up</h3>';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    echo '
    <form method="post" action="">
        Username: <input type="text" name="user_name" required><br>
        Password: <input type="password" name="user_pass" required><br>
        Password again: <input type="password" name="user_pass_check" required><br>
        E-mail: <input type="email" name="user_email" required><br>
        <input type="submit" value="Sign up">
    </form>';

} else {

    $errors = [];

    $user_name = trim($_POST['user_name'] ?? '');
    $user_pass = $_POST['user_pass'] ?? '';
    $user_pass_check = $_POST['user_pass_check'] ?? '';
    $user_email = trim($_POST['user_email'] ?? '');

    // USERNAME CHECK
    if ($user_name === '') {
        $errors[] = 'Username cannot be empty.';
    } elseif (!ctype_alnum($user_name)) {
        $errors[] = 'Username can only contain letters and digits.';
    } elseif (strlen($user_name) > 30) {
        $errors[] = 'Username cannot be longer than 30 characters.';
    }

    // PASSWORD CHECK
    if ($user_pass === '') {
        $errors[] = 'Password cannot be empty.';
    } elseif ($user_pass !== $user_pass_check) {
        $errors[] = 'Passwords do not match.';
    }

    // EMAIL CHECK
    if ($user_email === '' || !filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }

    // SHOW ERRORS
    if (!empty($errors)) {

        echo '<h4>Fix these errors:</h4><ul>';

        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }

        echo '</ul>';

    } else {

        // 🔐 SECURE PASSWORD HASHING
        $hashed_password = password_hash($user_pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (user_name, user_pass, user_email, user_date, user_level)
                VALUES (?, ?, ?, NOW(), 0)";

        if ($stmt = mysqli_prepare($conn, $sql)) {

            mysqli_stmt_bind_param(
                $stmt,
                'sss',
                $user_name,
                $hashed_password,
                $user_email
            );

            if (mysqli_stmt_execute($stmt)) {
                echo 'Successfully registered. You can now <a href="signin.php">sign in</a>!';
            } else {
                echo 'Database error: ' . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);

        } else {
            echo 'Prepare failed: ' . mysqli_error($conn);
        }
    }
}

include 'footer.php';
?>