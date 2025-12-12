<?php
session_start();
require_once("connectSql.php");  // Ensure this file connects to your MySQL database

$username = $password = "";
$username_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter a username.";
    } else {
        $username = trim($_POST["username"]);
    }

    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT username, password, role FROM user WHERE username = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $username, $hashed_password, $role);
                    
                    if (mysqli_stmt_fetch($stmt)) {
                        if ($password == $hashed_password) {
                            $_SESSION['login_time'] = time();
                            $_SESSION['loggedin'] = true;
                            $_SESSION['username'] = $username;

                            if ($role === 'admin') {
                                $sql_admin = "SELECT id, username FROM admin_users WHERE username = ?";
                                
                                if ($stmt_admin = mysqli_prepare($link, $sql_admin)) {
                                    mysqli_stmt_bind_param($stmt_admin, "s", $username);
                                    
                                    if (mysqli_stmt_execute($stmt_admin)) {
                                        mysqli_stmt_bind_result($stmt_admin, $id, $username);
                                        
                                        if (mysqli_stmt_fetch($stmt_admin)) {
                                            $_SESSION['id'] = $id;
                                            $_SESSION['admin'] = true;
                                            header("Location: admin.php");  
                                            exit;
                                        }
                                    }
                                    mysqli_stmt_close($stmt_admin);
                                }
                            } else {
                                echo "after acc";
                                $sql_user = "SELECT id, username FROM user_accounts WHERE username = ?";
                                
                                if ($stmt_user = mysqli_prepare($link, $sql_user)) {
                                    echo "after acc";
                                    mysqli_stmt_bind_param($stmt_user, "s", $username);
                                    
                                    if (mysqli_stmt_execute($stmt_user)) {
                                        echo "after acc";
                                        mysqli_stmt_bind_result($stmt_user, $id, $username);
                                        
                                        if (mysqli_stmt_fetch($stmt_user)) {
                                            echo "after acc5";
                                            $_SESSION['id'] = $id;
                                            $_SESSION['admin'] = false;
                                            echo "after acc8";
                                            // Retrieve bank account related to user id
                                            $sql_bank = "SELECT account_number FROM bank_accounts WHERE user_id = ?";
                                            echo $id;
                                            mysqli_stmt_close($stmt_user);
                                            if ($stmt_bank = mysqli_prepare($link, $sql_bank)) {
                                                echo "after acc2";
                                                mysqli_stmt_bind_param($stmt_bank, "i", $id);
                                                
                                                if (mysqli_stmt_execute($stmt_bank)) {
                                                    mysqli_stmt_bind_result($stmt_bank, $account_number);
                                                    
                                                    if (mysqli_stmt_fetch($stmt_bank)) {
                                                        $_SESSION['acc'] = $account_number;
                                                        header("Location: Transaction.php");  // Redirect to user dashboard
                                                        exit;
                                                    }
                                                }
                                                mysqli_stmt_close($stmt_bank);
                                            }
                                            else{
                                                echo mysqli_error($link);
                                            }
                                        }
                                    }
                                    mysqli_stmt_close($stmt_user);
                                }
                            }
                        } else {
                            $login_err = "Invalid username or password.";
                        }
                    }
                } else {
                    $login_err = "No account found with that username.";
                }
            } else {
                $login_err = "Oops! Something went wrong. Please try again later.";
            }
           

            mysqli_stmt_close($stmt);
        }
    }
    echo $login_err;
    mysqli_close($link);
}
?>