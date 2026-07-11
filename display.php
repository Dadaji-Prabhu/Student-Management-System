<?php 
    require 'connection.php'; // Connect to MongoDB

    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Sanitize input
        $name = htmlspecialchars(trim($_POST['name']));
        $usn = htmlspecialchars(trim($_POST['usn']));
        $semester = (int) $_POST['semester'];
        $gender = htmlspecialchars($_POST['gender']);

    // Insert into MongoDB
        $insertResult = $collection->insertOne([
            'name' => $name,
            'usn' => $usn,
            'semester' => $semester,
            'gender' => $gender
    ]);

    if ($insertResult->getInsertedCount() == 1) {
        $success = true;
    } else {
        $success = false;
    }
} else {
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Submitted Student Data</title>
  <style>
    body {
        background-color: #dfe7d1ff;
    }
</style>
</head>
<body>
  <h2>Submitted Student Information</h2>

  <?php if (isset($success) && $success): ?>
    <p style="color:green;">Data saved successfully to MongoDB!</p>
  <?php else: ?>
    <p style="color:red;">Failed to save data.</p>
  <?php endif; ?>

  <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
  <p><strong>USN:</strong> <?php echo htmlspecialchars($usn); ?></p>
  <p><strong>Semester:</strong> <?php echo $semester; ?></p>
  <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>

  <a href="index.php">Go Back</a>
</body>
</html>


