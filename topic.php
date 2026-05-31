<?php

include 'connect.php';
include 'header.php';

// 1. Check topic ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<p>No valid topic selected.</p>';
    include 'footer.php';
    exit;
}

$topic_id = (int) $_GET['id'];

/* =========================================================
   2. INSERT NEW POST
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_post'])) {

    if (isset($_SESSION['user_id'])) {

        $post_content = trim($_POST['post_content']);
        $user_id = (int) $_SESSION['user_id'];

        if (!empty($post_content)) {

            $stmt = $conn->prepare("
                INSERT INTO posts (post_content, post_date, post_topic, post_by)
                VALUES (?, NOW(), ?, ?)
            ");

            $stmt->bind_param("sii", $post_content, $topic_id, $user_id);
            $stmt->execute();
            $stmt->close();

            header("Location: topic.php?id=" . $topic_id);
            exit;
        }

    } else {
        echo '<p>You must be logged in to post.</p>';
    }
}

/* =========================================================
   3. GET TOPIC + CATEGORY
========================================================= */
$stmt = $conn->prepare("
    SELECT 
        t.topic_id,
        t.topic_subject,
        c.cat_id,
        c.cat_name
    FROM topics t
    JOIN categories c ON t.topic_cat = c.cat_id
    WHERE t.topic_id = ?
");

$stmt->bind_param("i", $topic_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo '<p>Topic not found.</p>';
    include 'footer.php';
    exit;
}

$topic = $result->fetch_assoc();

// Title
echo '<h2>' . htmlspecialchars($topic['topic_subject']) . '</h2>';

// Category link (FIXED cat_id)
echo '<p>
    Category: 
    <a href="category.php?cat_id=' . (int)$topic['cat_id'] . '">
        ' . htmlspecialchars($topic['cat_name']) . '
    </a>
</p>';

/* =========================================================
   4. GET POSTS + USERNAMES
========================================================= */
$stmt = $conn->prepare("
    SELECT 
        p.post_content,
        p.post_date,
        u.user_name
    FROM posts p
    JOIN users u ON p.post_by = u.user_id
    WHERE p.post_topic = ?
    ORDER BY p.post_date ASC
");

$stmt->bind_param("i", $topic_id);
$stmt->execute();
$posts_result = $stmt->get_result();

if (!$posts_result) {
    echo '<p>Posts could not be displayed.</p>';
    include 'footer.php';
    exit;
}

/* =========================================================
   5. DISPLAY POSTS
========================================================= */
if ($posts_result->num_rows === 0) {

    echo '<p>No posts in this topic yet.</p>';

} else {

    echo '<table border="1">
            <tr>
                <th>User</th>
                <th>Message</th>
                <th>Date</th>
            </tr>';

    while ($post = $posts_result->fetch_assoc()) {

        echo '<tr>';

            echo '<td>' . htmlspecialchars($post['user_name']) . '</td>';

            echo '<td>' . nl2br(htmlspecialchars($post['post_content'])) . '</td>';

            echo '<td>' . date('d-m-Y H:i', strtotime($post['post_date'])) . '</td>';

        echo '</tr>';
    }

    echo '</table>';
}

/* =========================================================
   6. REPLY FORM
========================================================= */
if (isset($_SESSION['user_id'])) {

    echo '<h3>Reply to this topic</h3>';

    echo '
    <form method="post" action="">
        <textarea name="post_content" rows="5" cols="50" required></textarea><br>
        <input type="submit" name="submit_post" value="Post reply">
    </form>
    ';

} else {
    echo '<p>You must be logged in to reply.</p>';
}

$stmt->close();

include 'footer.php';
?>