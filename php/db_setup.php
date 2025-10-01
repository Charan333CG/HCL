<?php

require_once 'config.php';


function setupMySQL() {
    global $mysql_host, $mysql_user, $mysql_password, $mysql_db;
    
    try {

        $conn = new mysqli($mysql_host, $mysql_user, $mysql_password);
        
        if ($conn->connect_error) {
            throw new Exception("MySQL Connection failed: " . $conn->connect_error);
        }
        

        $sql = "CREATE DATABASE IF NOT EXISTS $mysql_db";
        if ($conn->query($sql) === TRUE) {
            echo "Database created successfully or already exists<br>";
        } else {
            throw new Exception("Error creating database: " . $conn->error);
        }
        

        $conn->select_db($mysql_db);
        

        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        if ($conn->query($sql) === TRUE) {
            echo "Users table created successfully or already exists<br>";
        } else {
            throw new Exception("Error creating users table: " . $conn->error);
        }
        
        $conn->close();
        return true;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "<br>";
        return false;
    }
}


function setupMongoDB() {
    try {
        $mongo_db = connectMongoDB();
        if ($mongo_db) {
            $manager = new \MongoDB\Driver\Manager("mongodb://localhost:27017");
     

            $command = new \MongoDB\Driver\Command([
                'createIndexes' => 'profiles',
                'indexes' => [
                    [
                        'key' => ['user_id' => 1],
                        'name' => 'user_id_1',
                        'unique' => true
                    ]
                ]
            ]);
            
            $manager->executeCommand($mongo_db, $command);
            echo "MongoDB index created successfully<br>";
            
            return true;
        } else {
            echo "Failed to connect to MongoDB<br>";
            return false;
        }
    } catch (Exception $e) {
        echo "MongoDB Error: " . $e->getMessage() . "<br>";
        return false;
    }
}


function setupRedis() {
    try {
        $redis = connectRedis();
        if ($redis) {
            echo "Redis connection successful<br>";
            return true;
        } else {
            echo "Failed to connect to Redis<br>";
            return false;
        }
    } catch (Exception $e) {
        echo "Redis Error: " . $e->getMessage() . "<br>";
        return false;
    }
}


echo "<h2>Setting up databases...</h2>";
echo "<h3>MySQL Setup</h3>";
setupMySQL();
echo "<h3>MongoDB Setup</h3>";
setupMongoDB();
echo "<h3>Redis Setup</h3>";
setupRedis();
echo "<h2>Setup complete!</h2>";
echo "<p>You can now <a href='../index.html'>return to the homepage</a>.</p>";
?>