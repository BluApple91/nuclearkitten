<?php
// category.php

include 'connect.php';
include 'header.php';

// 1. Veilig ophalen van cat_id
$cat_id = filter_input(INPUT_GET, 'cat_id', FILTER_VALIDATE_INT);

if (!$cat_id) {
    echo '<p>No valid category selected.</p>';
    include 'footer.php';
    exit;
}

// 2. Haal categorie op (prepared statement)
$stmt = $conn->prepare("SELECT cat_id, cat_name, cat_description FROM categories WHERE cat_id = ?");
$stmt->bind_param("i", $cat_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    echo '<p>Category could not be displayed.</p>';
    include 'footer.php';
    exit;
}

if ($result->num_rows === 0) {
    echo '<p>This category does not exist.</p>';
    include 'footer.php';
    exit;
}

// 3. Categorie data
$category = $result->fetch_assoc();

echo '<h2>Topics in "' . htmlspecialchars($category['cat_name']) . '" category</h2>';
echo '<p>' . htmlspecialchars($category['cat_description']) . '</p>';

// 4. Topics ophalen
$stmt = $conn->prepare("SELECT topic_id, topic_subject, topic_date FROM topics WHERE topic_cat = ?");
$stmt->bind_param("i", $cat_id);
$stmt->execute();
$topics_result = $stmt->get_result();

if (!$topics_result) {
    echo '<p>Topics could not be displayed.</p>';
    include 'footer.php';
    exit;
}

// 5. Topics tonen
if ($topics_result->num_rows === 0) {

    echo '<p>There are no topics in this category yet.</p>';

} else {

    echo '<table border="1">
            <tr>
                <th>Topic</th>
                <th>Created at</th>
            </tr>';

    while ($topic = $topics_result->fetch_assoc()) {

        echo '<tr>';

            echo '<td>';
                echo '<h3>
                        <a href="topic.php?id=' . (int)$topic['topic_id'] . '">'
                        . htmlspecialchars($topic['topic_subject']) .
                     '</a>
                     </h3>';
            echo '</td>';

            echo '<td>';
                echo date('d-m-Y', strtotime($topic['topic_date']));
            echo '</td>';

        echo '</tr>';
    }

    echo '</table>';
}

// cleanup
$stmt->close();

include 'footer.php';
?>