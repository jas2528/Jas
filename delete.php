<?php
include "connect.php";

$id = $_GET['movieID'];

$sql = "DELETE FROM students WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header("Location: index.php");
exit;

?>