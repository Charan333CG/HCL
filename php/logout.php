<?php
require_once 'config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['token']) ? $_POST['token'] : '';
    
    if (empty($token)) {
        sendResponse('error', 'Token is required');
    }
    

    try {
        $redis = connectRedis();
        if ($redis) {

            $user_id = $redis->get("user_token:$token");
            
            if ($user_id) {

                $redis->del("user_token:$token");
                $redis->del("user_session:$user_id");
            }
        }
    } catch (Exception $e) {
        error_log("Redis Error: " . $e->getMessage());

    }
    
    sendResponse('success', 'Logout successful');
} else {
    sendResponse('error', 'Invalid request method');
}
?>