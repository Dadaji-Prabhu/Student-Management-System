<?php
require 'connection.php';
use MongoDB\BSON\ObjectId;

$filter = [];

// Check if id is given in URL
if (isset($_GET['id']) && preg_match('/^[a-f\d]{24}$/i', $_GET['id'])) {
    $filter = ['_id' => new ObjectId($_GET['id'])];
}
// Check if usn is given in URL
elseif (isset($_GET['usn']) && $_GET['usn'] !== '') {
    $filter = ['usn' => $_GET['usn']];
}

// Fetch records
$records = $collection->find($filter);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .center { text-align: center; }
    </style>
</head>
<body>

<h2>Student Records</h2>
<table>
    <tr>
        <th>ID</th>
        <th>USN</th>
        <th>Name</th>
        <th>Department</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($records as $record): ?>
        <tr>
            <td><?php echo $record->_id; ?></td>
            <td><?php echo htmlspecialchars($record->usn ?? ''); ?></td>
            <td><?php echo htmlspecialchars($record->name ?? ''); ?></td>
            <td><?php echo htmlspecialchars($record->department ?? ''); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $record->_id; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $record->_id; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="center">
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
