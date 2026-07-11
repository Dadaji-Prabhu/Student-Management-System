<?php
require 'connection.php';
use MongoDB\BSON\ObjectId;

$id = $_GET['id'] ?? null;
$usn = $_GET['usn'] ?? null;

if (!$id && !$usn) {
    header("Location: list.php");
    exit();
}

// POST request = update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $newUsn = htmlspecialchars(trim($_POST['usn']));
    $semester = (int) $_POST['semester'];
    $gender = htmlspecialchars($_POST['gender']);

    // Build filter based on what's available
    if ($id) {
        $filter = ['_id' => new ObjectId($id)];
    } else {
        $filter = ['usn' => $usn];
    }

    $updateResult = $collection->updateOne(
        $filter,
        ['$set' => [
            'name' => $name,
            'usn' => $newUsn,
            'semester' => $semester,
            'gender' => $gender
        ]]
    );

    if ($updateResult->getModifiedCount() == 1) {
        header("Location: list.php?msg=updated");
        exit();
    } else {
        if ($updateResult->getMatchedCount() == 1) {
            $error = "No changes made because the data is the same.";
        } else {
            $error = "Update failed: No matching record found.";
        }
    }
} 
// GET request = load existing student
else {
    if ($id) {
        $student = $collection->findOne(['_id' => new ObjectId($id)]);
    } else {
        $student = $collection->findOne(['usn' => $usn]);
    }

    if (!$student) {
        header("Location: list.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Student</title>
</head>
<body>
  <h2>Edit Student</h2>

  <?php if (isset($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
  <?php endif; ?>

  <form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>

    <label>USN:</label><br>
    <input type="text" name="usn" value="<?php echo htmlspecialchars($student['usn']); ?>" required><br><br>

    <label>Semester:</label><br>
    <input type="number" name="semester" min="1" max="8" value="<?php echo $student['semester']; ?>" required><br><br>

    <label>Gender:</label><br>
    <input type="radio" name="gender" value="Male" <?php if ($student['gender'] == 'Male') echo 'checked'; ?>> Male
    <input type="radio" name="gender" value="Female" <?php if ($student['gender'] == 'Female') echo 'checked'; ?>> Female<br><br>

    <button type="submit">Update Student</button>
  </form>

  <br>
  <a href="list.php">Back to List</a>
</body>
</html>
