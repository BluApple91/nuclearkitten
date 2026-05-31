<?php



include 'connect.php';
include 'header.php';

echo '<h3>Sign in</h3>';

// ALREADY SIGNED IN
if (isset($_SESSION['signed_in']) && $_SESSION['signed_in'] === true) {

    echo 'You are already signed in. <a href="signout.php">Sign out</a>.';

} else {

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {

        echo '
        <form method="post" action="">
            Username: <input type="text" name="user_name" required><br>
            Password: <input type="password" name="user_pass" required><br>
            <input type="submit" value="Sign in">
        </form>';

    } else {

        $errors = [];

        $user_name = trim($_POST['user_name'] ?? '');
        $user_pass = $_POST['user_pass'] ?? '';

        if ($user_name === '') {
            $errors[] = 'Username cannot be empty.';
        }

        if ($user_pass === '') {
            $errors[] = 'Password cannot be empty.';
        }

        if (!empty($errors)) {

            echo '<ul>';
            foreach ($errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul>';

        } else {

            $sql = "SELECT user_id, user_name, user_pass, user_level
                    FROM users
                    WHERE user_name = ?";

            if ($stmt = mysqli_prepare($conn, $sql)) {

                mysqli_stmt_bind_param($stmt, 's', $user_name);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);

                if ($row = mysqli_fetch_assoc($result)) {

                    // VERIFY PASSWORD (MODERN)
                    if (password_verify($user_pass, $row['user_pass'])) {

                        $_SESSION['signed_in'] = true;
                        $_SESSION['user_id'] = $row['user_id'];
                        $_SESSION['user_name'] = $row['user_name'];
                        $_SESSION['user_level'] = $row['user_level'];

                        echo 'Welcome, ' . htmlspecialchars($row['user_name']) .
                             '. <a href="index.php">Go to forum</a>.';

                    } else {
                        echo 'Wrong username or password.';
                    }

                } else {
                    echo 'Wrong username or password.';
                }

                mysqli_stmt_close($stmt);

            } else {
                echo 'Database error: ' . mysqli_error($conn);
            }
        }
    }
}

include 'footer.php';
?>
