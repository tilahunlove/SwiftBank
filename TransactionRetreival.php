<?php



require_once "connectSql.php";


$account=$_SESSION['acc'];
retreiveTransaction();
function retreiveBalance(){
    global $link,$account;
    $sql="select balance from bank_accounts where account_number='$account'";
    $result=mysqli_query($link,$sql);
    $row=mysqli_fetch_array($result);
    $balance=$row["0"];
    return $balance;
}

function retreiveTransaction()
{
    $account=$_SESSION['acc'];
    
    
    global $link,$account;
    $stmt="select id from bank_accounts where account_number='$account'";
    $result=mysqli_query($link,$stmt) or die(mysqli_error($link));
    $row=mysqli_fetch_array($result);
    $bankId=$row['0'];
    $userId = isset($_SESSION['id']);
    $transactions = array();

    $sql = "SELECT 
           amount, receiver_acc_no, sender_acc_no, transaction_reason,transfer_date
        FROM 
            transfer_records
        WHERE 
        receiver_acc_no = ? or sender_acc_no=?";

    $stmt = mysqli_prepare($link, $sql);
    if (!$stmt) {
        echo("Error preparing SQL statement: " . mysqli_error($link));
        return $transactions;
    }

    if (!mysqli_stmt_bind_param($stmt, "ii", $account,$account)) {
        echo("Error binding parameters: " . mysqli_error($link));
        return $transactions;
    }

    if (!mysqli_stmt_execute($stmt)) {
        echo("Error executing SQL statement: " . mysqli_error($link));
        return $transactions;
    }

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        echo("Error getting result: " . mysqli_error($link));
        return $transactions;
    }
  
    while ($row = mysqli_fetch_assoc($result)) {
             $transaction = array();
            $transaction[]=$row['amount'];
            
            $transaction[]=$row['receiver_acc_no'];
            $transaction[]=$row['sender_acc_no'];
            $transaction[]=$row['transaction_reason'];
            $transaction[]=$row['transfer_date'];
            $transactions[]=$transaction;

    }

    mysqli_stmt_close($stmt);
    
    return $transactions;
}

function getName($accountNumber)
{
    global $link;
    $sql = "
        SELECT
            u.first_name,
            u.last_name
        FROM
            bank_accounts b
        JOIN
            user_accounts u ON b.user_id = u.id
        WHERE
            b.account_number = ?
        LIMIT 1
    ";
    $stmt = mysqli_prepare($link, $sql);
    if (!$stmt) {
        error_log("Error preparing SQL statement: " . mysqli_error($link));
        return "";
    }

    if (!mysqli_stmt_bind_param($stmt, "s", $accountNumber)) {
        error_log("Error binding parameters: " . mysqli_error($link));
        return "";
    }

    if (!mysqli_stmt_execute($stmt)) {
        error_log("Error executing SQL statement: " . mysqli_error($link));
        return "";
    }

    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        error_log("Error getting result: " . mysqli_error($link));
        return "";
    }

    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['first_name'] . $row['last_name'];
        mysqli_stmt_close($stmt);
        return $name;
    }

    mysqli_stmt_close($stmt);
    return "";
}
?>