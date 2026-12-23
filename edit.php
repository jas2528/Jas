<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student) {
    die("Student not found");
}

if(isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    $sql = "UPDATE students
            SET name = ?, email = ?, age = ?, course = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $age,
        $course,
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Student</h1>

<form method="POST">

    Name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($student['name']); ?>"
    required>
    <br><br>

    Email:
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['email']); ?>"
    required>
    <br><br>

    Age:
    <input type="number" name="age"
    value="<?php echo htmlspecialchars($student['age']); ?>"
    required>
    <br><br>

    Course:
    <input type="text" name="course"
    value="<?php echo htmlspecialchars($student['course']); ?>"
    required>
    <br><br>

    <button type="submit" name="update">
        Update Student
    </button>

</form>

<br>

<a href="index.php">Back</a>

</body>
</html>