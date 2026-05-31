<?php
include 'connect.php';
include 'header.php';

$sql = "SELECT cat_id, cat_name, cat_description FROM categories";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo 'The categories could not be displayed, please try again later.';
} else {

    if (mysqli_num_rows($result) == 0) {
        echo 'No categories defined yet.';
    } else {

        echo '<table>';

        echo '
        <tr>
            <th>Category</th>
            <th>Last topic</th>
        </tr>';

        while ($row = mysqli_fetch_assoc($result)) {

            echo '<tr>';

            // CATEGORY
            echo '<td class="leftpart">';
            echo '<h3>
                    <a href="category.php?cat_id=' . (int)$row['cat_id'] . '">'
                    . htmlspecialchars($row['cat_name']) .
                  '</a>
                  </h3>';

            echo htmlspecialchars($row['cat_description']);
            echo '</td>';

            // LAST TOPIC (placeholder)
            echo '<td class="rightpart">';
            echo '<a href="topic.php?id=1">Topic subject</a><br>';
            echo '<small>at 10-10</small>';
            echo '</td>';

            echo '</tr>';
        }

        echo '</table>';
    }
}

include 'footer.php';
?>