<?php
require 'vendor/autoload.php'; // MongoDB PHP library via composer

function getMongoClient() {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    return $client;
}

function logLoginActivity($userId, $email, $success) {
    $client = getMongoClient();
    $collection = $client->your_database->login_logs;
    $collection->insertOne([
        'userId' => $userId,
        'email' => $email,
        'success' => $success,
        'timestamp' => new MongoDB\BSON\UTCDateTime()
    ]);
}
?>
