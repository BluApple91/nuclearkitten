<?php


// Maak alle session data leeg
$_SESSION = [];

// Verwijder de session cookie (extra veilig)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect naar homepage of login
header("Location: index.php");
exit;

?>