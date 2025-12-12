<?php
session_start();
include_once("TransactionRetreival.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}
?>
<!doctype html>
<html>
    
    <head>
        <link rel="stylesheet" href="static/css/bootstrap.min.css">
        <style>
        .container {
            float: left;
            width: 50%;
            padding: 20px;
            box-sizing: border-box;
            
        }
        .tableContainer{
            margin-left:100px;
        }
        
    </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <h1 class="navbar-brand">Swift Bank</h1>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                        
                        
                        <li class="nav-item"><a class="nav-link" href="loan.html">Loan</a></li>
                    </ul>
                    
                </div>
                
            </div>
            <li class="nav-item"><a class="nav-link" href="updateProfile.php">Edit Profile</a></li>
            <form action="stopSession.php" method="post">
                <input type="submit" value="logout"  class="nav-item">
            </form>
        </nav>
        <div class="container" style="max-width: 500px;">
            <h1>Transfer Form</h1>
            <form action="Transact.php" method="post">
                <div class="form-group">
                    <label for="amount">Amount:</label>
                    <input type="number" step="0.02" class="form-control" id="amount" name="Amount">
                </div>
                <div class="form-group">
                    <label for="accNo">Receiver Account Number:</label>
                    <input type="number" class="form-control" id="accNo" name="AccNo">
                </div>
                
                <div class="form-group">
                    <label for="reason">Transaction Reason:</label>
                     <input type="text" class="form-control" id="reason" name="reason" >
                </div>
                
                
                
                <button type="submit" id="transfer" class="btn btn-primary" >Transfer</button>
            </form>
            <br>
            <label id="error" style="color:red"></label>
        </div>
        <?php
               
            $transactionDetails=retreiveTransaction();
            echo "<div class='container tableContainer' style='max-width:500px;'>";
            echo "<table style='border:0.1px solid lightgray'>";
                echo "<tr>";
                    
                    echo "<th style='border:0.1px solid lightgray'>Amount</th>";
                    echo "<th style='border:0.1px solid lightgray'>Sender Name</th>";
                    echo "<th style='border:0.1px solid lightgray'>Reciever Name</th>";
                    echo "<th style='border:0.1px solid lightgray'>Reason</th>";
                    echo "<th style='border:0.1px solid lightgray'>Date</th>";
                echo "</tr>";
                
        
            
            foreach($transactionDetails as $transaction){
                
                echo "<tr>";
                foreach($transaction as $transactionDetail){
                    echo "<td style='border:0.1px solid lightgray'> $transactionDetail</td>";
                }
                echo "</tr>";
            }

                    
            echo "</table>";
        echo "</div>";
        $balance=retreiveBalance();
        echo "<br><h4> Current Balance is: $balance  birr</h4>";
?>  
            
    </body>
    
</html>