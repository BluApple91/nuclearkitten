<?php



include 'connect.php';
include 'header.php';

echo '<h2>Create a topic</h2>';

// 1. CHECK LOGIN
if (!isset($_SESSION['signed_in']) || $_SESSION['signed_in'] !== true) {

    echo 'Sorry, you have to be <a href="/forum/signin.php">signed in</a> to create a topic.';
    include 'footer.php';
    exit;
}

// 2. SHOW FORM
if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    $sql = "SELECT cat_id, cat_name FROM categories";
    $result = mysqli_query($conn, $sql);

    if (!$result) {

        echo 'Error while selecting from database. Please try again later.';

    } elseif (mysqli_num_rows($result) == 0) {

        if ($_SESSION['user_level'] == 1) {
            echo 'You have not created categories yet.';
        } else {
            echo 'Before you can post a topic, an admin must create categories.';
        }

    } else {

        echo '
        <form method="post" action="">
            Subject:<br>
            <input type="text" name="topic_subject" required><br><br>

            Category:<br>
            <select name="topic_cat">';

        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . (int)$row['cat_id'] . '">' .
                 htmlspecialchars($row['cat_name']) .
                 '</option>';
        }

        echo '
            </select><br><br>

            Message:<br>
            <textarea name="post_content" required></textarea><br><br>

            <input type="submit" value="Create topic">
        </form>';
    }

} else {

    // 3. PROCESS FORM
    $topic_subject = trim($_POST['topic_subject'] ?? '');
    $topic_cat = (int)($_POST['topic_cat'] ?? 0);
    $post_content = trim($_POST['post_content'] ?? '');
    $topic_by = $_SESSION['user_id'];

    $errors = [];

    if ($topic_subject === '') {
        $errors[] = 'Subject cannot be empty.';
    }

    if ($post_content === '') {
        $errors[] = 'Message cannot be empty.';
    }

    if ($topic_cat <= 0) {
        $errors[] = 'Invalid category.';
    }

    if (!empty($errors)) {

        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';

    } else {

        // 4. TRANSACTION START
        mysqli_begin_transaction($conn);

        try {

            // INSERT TOPIC
            $sql = "INSERT INTO topics (topic_subject, topic_date, topic_cat, topic_by)
                    VALUES (?, NOW(), ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'sii', $topic_subject, $topic_cat, $topic_by);
            mysqli_stmt_execute($stmt);

            $topicid = mysqli_insert_id($conn);

            // INSERT FIRST POST
            $sql = "INSERT INTO posts (post_content, post_date, post_topic, post_by)
                    VALUES (?, NOW(), ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'sii', $post_content, $topicid, $topic_by);
            mysqli_stmt_execute($stmt);

            mysqli_commit($conn);

            echo 'You have successfully created <a href="topic.php?id=' . $topicid . '">your new topic</a>.';

        } catch (Exception $e) {

            mysqli_rollback($conn);
            echo 'An error occurred while creating your topic. Please try again later.';
        }
    }
}

include 'footer.php';

?>