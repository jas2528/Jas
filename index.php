<?php
include "connect.php";

$sql = "SELECT * FROM exam_movies";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Rating</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Movie Rating</h1>

<a href="add.php">Add Movie</a>

<table>
    <tr>
        <th>movieID</th>
        <th>Title</th>
        <th>Rating</th>

    </tr>

    <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>

    <tr>
        <td><?php echo $row['movieID']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['rating']; ?></td>

        <td>
            <a href="delete.php?id=<?php echo $row['movieID']; ?>"
               class="delete-btn"
               onclick="return confirm('Are you sure you want to delete this movie?');">

                Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>