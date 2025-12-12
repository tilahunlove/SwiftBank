<?php
session_start();
if (!isset($_SESSION['loggedin'])) {


  header('Location:login.html');
} else {
  if (!$_SESSION['admin']) {
    header('Location:Transaction.php');
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <title>Admin Interface</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    body {
      font-family: "Roboto", Arial, sans-serif;
      background-color: #f4f4f4;
    }

    .card {
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      background-color: #007bff;
      color: #fff;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .card-body {
      padding: 30px;
    }

    .btn {
      border-radius: 5px;
    }
  </style>
</head>

<body>
  <div class="container my-5">
    <h1 class="text-center mb-5">Welcome, Admin</h1>

    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h2 class="mb-0">Customer Management</h2>
          </div>
          <div class="card-body">
            <a href="adminTasks/addcustomer.php" class="btn btn-primary mb-3">
              <i class="fas fa-user-plus mr-2"></i>Add Customer
            </a>
            <a href="adminTasks/removecustomer.php" class="btn btn-danger mb-3">
              <i class="fas fa-user-minus mr-2"></i>Remove Customer
            </a>

          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h2 class="mb-0">Financial Operations</h2>
          </div>
          <div class="card-body">
            <a href="adminTasks/deposit.php" class="btn btn-success mb-3">
              <i class="fas fa-money-bill-alt mr-2"></i>Deposit
            </a>
            <a href="adminTasks/withdraw.php" class="btn btn-danger mb-3">
              <i class="fas fa-money-bill-alt mr-2"></i>Withdraw
            </a>
            <a href="adminTasks/maketransaction.php" class="btn btn-primary mb-3">
              <i class="fas fa-money-check-alt mr-2"></i>Make Transaction
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card">
          <div class="card-header">
            <h2 class="mb-0">Transactions</h2>
          </div>
          <div class="card-body">
            <a href="adminTasks/viewtransactions.php" class="btn btn-primary mb-3">
              <i class="fas fa-money-check-alt mr-2"></i>View Transactions
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>