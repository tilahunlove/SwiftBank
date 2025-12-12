<?php

session_start();

require_once("connectSql.php");

$senderacc = $_SESSION['acc'];
$receiveracc = $_POST['AccNo'];
$amount = $_POST['Amount'];
$reason = $_POST['reason'];
$check="select balance from bank_accounts where account_number='$senderacc'";
$selection = "SELECT * FROM bank_accounts WHERE account_number = '$receiveracc'";
$result = mysqli_query($link, $selection);
$checkResult= mysqli_query($link, $check);
$row=mysqli_fetch_assoc($checkResult);
$balance=$row['balance'];
if($balance>=$amount){

    if (mysqli_num_rows($result) > 0) {
        $sql = "INSERT INTO transfer_records (amount, receiver_acc_no, sender_acc_no, transaction_reason) 
            VALUES ('$amount', '$receiveracc', '$senderacc', '$reason')";

        if ($link->query($sql) === TRUE) {
            echo "Transaction record inserted successfully.<br>";
        } else {
            echo "Error inserting transaction record: " . $link->error . "<br>";
        }

        $sql = "UPDATE bank_accounts 
                SET balance = balance + $amount
                WHERE account_number = '$receiveracc'";

        if ($link->query($sql) === TRUE) {
            echo "Receiver's balance updated successfully.<br>";
        } else {
            echo "Error updating receiver's balance: " . $link->error . "<br>";
        }

        $sql = "UPDATE bank_accounts
                SET balance = balance - $amount
                WHERE account_number = '$senderacc'";

        if ($link->query($sql) === TRUE) {
            echo "Sender's balance updated successfully.<br>";
        } else {
            echo "Error updating sender's balance: " . $link->error . "<br>";
        }
    } else {
        echo "Account number doesn't exist: " . $receiveracc;
    }
    } 
    else {
        echo "You cann't transfer more than you have";
}
$link->close();
?>