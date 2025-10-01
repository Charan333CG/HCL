<?php
require 'vendor/autoload.php'; // MongoDB PHP driver
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$mongo = $mongoClient;
?>
