<?php
// create_cat.php



include 'connect.php';
include 'header.php';

echo '<h2>Create a category</h2>';

// ✅ Login check
if (!isset($_SESSION['user_id'])) {
    echo 'Sorry, you have to be <a href="/forum/signin.php">signed in</a> to create a category.';
    include 'footer.php';
    exit;
}

// ✅ (OPTIONEEL) Alleen admin
if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] != 1) {
    echo 'Only admins can create categories.';
    include 'footer.php';
    exit;
}

// Form tonen
if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    echo '<form method="post" action="">
        Category name:
        <input type="text" name="cat_name" required />

        Description:
        <textarea name="cat_description" required></textarea>

        <input type="submit" value="Create category" />
    </form>';

} else {

    // ✅ Insert met prepared statement
    $stmt = $conn->prepare("
        INSERT INTO categories (cat_name, cat_description)
        VALUES (?, ?)
    ");

    $stmt->bind_param(
        "ss",
        $_POST['cat_name'],
        $_POST['cat_description']
    );

    if ($stmt->execute()) {
        echo 'Category successfully created!';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
}

include 'footer.php';
?>