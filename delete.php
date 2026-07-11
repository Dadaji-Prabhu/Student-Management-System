<?php
require 'connection.php';
use MongoDB\BSON\ObjectId;

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = $_GET['id'];

// Delete document by _id
$deleteResult = $collection->deleteOne(['_id' => new ObjectId($id)]);

header("Location: list.php?msg=deleted");
exit();
