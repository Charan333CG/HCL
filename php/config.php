<?php

$mysql_host = 'localhost';
$mysql_user = 'root';
$mysql_password = '';
$mysql_db = 'guvi_user_auth';


$mongo_host = 'localhost';
$mongo_port = 27017;
$mongo_db = 'guvi_user_profiles';


$redis_host = 'localhost';
$redis_port = 6379;
$redis_password = null;


function connectMySQL() {
    global $mysql_host, $mysql_user, $mysql_password, $mysql_db;
    
    try {

        $conn = new mysqli($mysql_host, $mysql_user, $mysql_password);
        
        if ($conn->connect_error) {
            throw new Exception("MySQL Connection failed: " . $conn->connect_error);
        }
        

        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$mysql_db'");
        if ($result->num_rows == 0) {

            if (!$conn->query("CREATE DATABASE IF NOT EXISTS $mysql_db")) {
                throw new Exception("Failed to create database: " . $conn->error);
            }
            

            $conn->select_db($mysql_db);
            $createTableSQL = "CREATE TABLE IF NOT EXISTS users (
                id INT(11) AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            
            if (!$conn->query($createTableSQL)) {
                throw new Exception("Failed to create users table: " . $conn->error);
            }
        }
        
        // Select the database
        $conn->select_db($mysql_db);
        
        return $conn;
    } catch (Exception $e) {
        error_log($e->getMessage());
        return false;
    }
}

// Connect to MongoDB
function connectMongoDB() {
    global $mongo_host, $mongo_port, $mongo_db;
    
    try {
        // Check if MongoDB extension is loaded
        if (!extension_loaded('mongodb')) {
            throw new Exception("MongoDB extension is not loaded");
        }
        
        $mongo = new \MongoDB\Driver\Manager("mongodb://$mongo_host:$mongo_port");
        return $mongo_db; // Return database name for now, actual connection handled in specific files
    } catch (Exception $e) {
        error_log("MongoDB Connection failed: " . $e->getMessage());
        return false;
    }
}

// Connect to Redis
function connectRedis() {
    global $redis_host, $redis_port, $redis_password;
    
    try {
        // Check if Redis extension is loaded
        if (!extension_loaded('redis')) {
            throw new Exception("Redis extension is not loaded");
            return false;
        }
        
        $redis = new \Redis();
        if (!$redis->connect($redis_host, $redis_port, 2.0)) { // 2 second timeout
            throw new Exception("Could not connect to Redis server");
            return false;
        }
        
        if ($redis_password) {
            if (!$redis->auth($redis_password)) {
                throw new Exception("Redis authentication failed");
                return false;
            }
        }
        
        return $redis;
    } catch (Exception $e) {
        error_log("Redis Connection failed: " . $e->getMessage());
        return false;
    }
}

// Generate a random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Response helper function
function sendResponse($status, $message, $data = null) {
    $response = [
        'status' => $status,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}
?>