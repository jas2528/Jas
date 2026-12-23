<?php
include "connect.php";

if (isset($_POST['submit'])) {

    $name = $_POST['title'];
    $email = $_POST['rating'];
    

    $sql = "INSERT INTO exam_movies (title, rating)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $rating]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Add Movie</h1>

<form method="POST">

    Title:
    <input type="text" name="name" required>

    Rating:
    <select id="cars" name="cars" size="3">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>
    
    
    <button type="submit" name="submit">
        Save movie
    </button>

</form>

<a href="index.php">Back</a>

</body>
</html>