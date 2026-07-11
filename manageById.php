<?php
require 'connection.php';
use MongoDB\BSON\ObjectId;

$message = '';
$record = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $usn = trim($_POST['usn'] ?? '');
    $action = $_POST['action'] ?? '';

    // Validate and create filter
    if ($id !== '' && preg_match('/^[a-f\d]{24}$/i', $id)) {
        $filter = ['_id' => new ObjectId($id)];
    } elseif ($usn !== '') {
        $filter = ['usn' => $usn];
    } else {
        $message = "Please enter a valid MongoDB ID or USN.";
    }

    if ($message === '') {
        if ($action === 'find') {
            $record = $collection->findOne($filter);
            if (!$record) {
                $message = "Record not found.";
            }
        } elseif ($action === 'delete') {
            $deleteResult = $collection->deleteOne($filter);
            $message = $deleteResult->getDeletedCount() === 1 ? "Record deleted." : "Record not found.";
        } elseif ($action === 'update') {
            // Redirect to edit.php
            if (isset($filter['_id'])) {
                header("Location: edit.php?id=" . $id);
                exit();
            } else {
                $doc = $collection->findOne($filter);
                if ($doc) {
                    header("Location: edit.php?usn=" . urlencode($usn));
                    exit();
                } else {
                    $message = "Record not found for the given USN.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Manage Record by ID or USN</title>
</head>
<body>

<h2>Manage Record by MongoDB ID or USN</h2>

<form method="POST">
    <label>Enter MongoDB Record ID (24 characters):</label><br>
    <input type="text" name="id" value="<?php echo htmlspecialchars($_POST['id'] ?? '') ?>" style="width:400px"><br><br>

    <label>Or Enter USN:</label><br>
    <input type="text" name="usn" value="<?php echo htmlspecialchars($_POST['usn'] ?? '') ?>" style="width:400px"><br><br>

    <button type="submit" name="action" value="find">Find</button>
    <button type="submit" name="action" value="update">Update</button>
    <button type="submit" name="action" value="delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
</form>

<?php if ($message): ?>
    <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
<?php endif; ?>

<?php if ($record): ?>
    <h3>Record Details</h3>
    <ul>
        <li>Name: <?php echo htmlspecialchars($record['name']); ?></li>
        <li>USN: <?php echo htmlspecialchars($record['usn']); ?></li>
        <li>Semester: <?php echo htmlspecialchars($record['semester']); ?></li>
        <li>Gender: <?php echo htmlspecialchars($record['gender']); ?></li>
    </ul>
<?php endif; ?>

<br><a href="index.php">Back to Home</a>

</body>
</html>
