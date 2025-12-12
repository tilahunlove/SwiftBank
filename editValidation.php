<?php
session_start();
require_once("connectSql.php");
$prevUserName = $_SESSION['username'];
$firstN = $_POST['firstName'];
$lastN = $_POST['lastName'];
$username = $_POST['username'];
$email = $_POST['email'];
$previousPass = $_POST['previousPassword'];
$newPass = $_POST['newPassword'];
$confirmPass = $_POST['conPassword'];

$response = array();

if (empty($firstN) || empty($lastN) || empty($username) || empty($email) || empty($previousPass) || empty($confirmPass)) {
    $response['error'] = 'cannot be empty';
    $response['label_value'] = "New error message";
} else {
    if (strlen($newPass) >= 6) {
        if ($newPass === $confirmPass) {
            $sql = "UPDATE user_accounts SET first_name='$firstN', last_name='$lastN', email='$email', username='$username', password_hash='$newPass' WHERE username='$prevUserName'";
            $result = mysqli_query($link, $sql);
            if ($result) {
                $response['error'] = '';
                $response['label_value'] = "Update Successful";
            } else {
                $response['error'] = "Something went wrong please try again";
                $response['label_value'] = "Something went wrong please try again";
            }
        } else {
            $response['error'] = "Both password fields should match";
            $response['label_value'] = "Both password fields should match";
        }
    } else {
        $response['success'] = "Password length should be at least 6";
        $response['label_value'] = "Password length should be at least 6";
    }
}

header('Content-Type: application/json');
echo json_encode($response);