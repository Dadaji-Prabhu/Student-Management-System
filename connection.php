<?php
require 'vendor/autoload.php'; // Load Composer's MongoDB library

// Connect to MongoDB (default localhost)
$client = new MongoDB\Client("mongodb://localhost:27017");

// Select your database and collection
$db = $client->GIT;
$collection = $db->MCA_Students ;
?>
