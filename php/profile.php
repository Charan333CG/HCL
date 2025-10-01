<?php
header('Content-Type: application/json');
require 'db_mongo.php'; // MongoDB connection

$collection = $mongo->selectCollection("hcl_internship", "profiles");

if($_SERVER['REQUEST_METHOD']=='GET'){
    $user_id = $_GET['user_id'];
    $profile = $collection->findOne(['user_id'=>$user_id]);
    if($profile){
        echo json_encode(['status'=>'success','profile'=>$profile]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Profile not found']);
    }
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $user_id = $_POST['user_id'];
    $data = [
        'age'=>$_POST['age'],
        'dob'=>$_POST['dob'],
        'contact'=>$_POST['contact']
    ];
    $collection->updateOne(
        ['user_id'=>$user_id],
        ['$set'=>$data],
        ['upsert'=>true]
    );
    echo json_encode(['status'=>'success','message'=>'Profile updated successfully']);
}
?>
