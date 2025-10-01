<?php
header('Content-Type: application/json');
require 'db_mysql.php'; // include MySQL connection
require 'redis.php';     // include Redis connection

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    echo json_encode(['status'=>'error','message'=>'Email already registered']);
    exit;
}

// Insert user
$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss", $username, $email, $password);
if($stmt->execute()){
    $user_id = $stmt->insert_id;
    // Optionally set Redis session
    $redis->set("session:$user_id", time());
    $redis->expire("session:$user_id", 3600);
    echo json_encode(['status'=>'success','message'=>'Registered successfully','user_id'=>$user_id]);
} else {
    echo json_encode(['status'=>'error','message'=>'Registration failed']);
}
?>
