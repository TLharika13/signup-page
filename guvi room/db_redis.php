<?php
function getRedis() {
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6379);
    return $redis;
}

function storeSession($token, $userId) {
    $redis = getRedis();
    // Expire after 1 hour
    $redis->setex("session:$token", 3600, $userId);
}

function getUserIdBySession($token) {
    $redis = getRedis();
    return $redis->get("session:$token");
}

function removeSession($token) {
    $redis = getRedis();
    $redis->del("session:$token");
}
?>
