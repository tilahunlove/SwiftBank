<!DOCTYPE html>
<html>

<head>
  <title>Transfer Form</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
    .form-group {
      margin-bottom: 1.5rem;
    }

    label {
      font-weight: bold;
    }

    .form-control {
      border-radius: 0.25rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }

    .btn-primary:hover {
      background-color: #0069d9;
      border-color: #0062cc;
    }
  </style>
</head>

<body>
  <div class="container" style="max-width: 500px; margin-top: 3rem">
    <h1 class="text-center mb-4">Transfer Form</h1>
    <form>
      <div class="form-group">
        <label for="senderAccNo">Sender Account Number:</label>
        <input type="number" class="form-control" id="senderAccNo" name="senderAccNo" required />
      </div>
      <div class="form-group">
        <label for="amount">Amount:</label>
        <input type="number" step="0.02" class="form-control" id="amount" name="Amount" required />
      </div>
      <div class="form-group">
        <label for="accNo">Receiver Account Number:</label>
        <input type="number" class="form-control" id="accNo" name="AccNo" required />
      </div>
      <div class="form-group">
        <label for="reason">Transaction Reason:</label>
        <input type="text" class="form-control" id="reason" name="reason" required />
      </div>
      <div class="form-group">
        <label for="receiverName">Receiver Name:</label>
        <input type="text" class="form-control" id="receiverName" name="receiverName" readonly />
      </div>
      <button type="submit" class="btn btn-primary btn-block">
        Transfer
      </button>
    </form>
  </div>
  <?php
  // Database connection details
  $servername = "localhost";
  $username = "root";
  $password = "";
  $database = "swift_bank";

  // Create connection
  $conn = new mysqli($servername, $username, $password, $database);

  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  // Check if the form is submitted if ($_SERVER["REQUEST_METHOD"] == "POST")
  { // Get the form data $senderAccNo = $_POST["senderAccNo"]; $amount =
    $_POST["Amount"];
    $accNo = $_POST["AccNo"];
    $reason = $_POST["reason"];
    $receiverName = $_POST["receiverName"]; // Insert into transfer_records
    $sql = "INSERT INTO transfer_records (sender_acc_no, receiver_acc_no,
    bank_accountsamount, transaction_reason) VALUES ('$senderAccNo', '$accNo',
    '$amount', '$reason')";
    if ($conn->query($sql) === TRUE) { // Insert into
      $transactionType = "Transfer";
      $sql = "INSERT INTO
    transactions (bank_account_id, transaction_type, amout, reason) VALUES
    ((SELECT id FROM bank_accounts WHERE account_number = '$senderAccNo'),
    '$transactionType', '-$amount', '$reason')";
      if (
        $conn->query($sql) ===
        TRUE
      ) {
        $sql = "INSERT INTO transactions (bank_account_id, transaction_type,
    amout, reason) VALUES ((SELECT id FROM bank_accounts WHERE account_number =
    '$accNo'), '$transactionType', '$amount', '$reason')";
        if ($conn->query($sql) === TRUE) {
          echo "Transfer successful!";
        } else {
          echo
          "Error: " . $sql . "<br />" . $conn->error;
        }
      } else {
        echo "Error: " . $sql
          . "<br />" . $conn->error;
      }
    } else {
      echo "Error: " . $sql . "<br />" .
        $conn->error;
    }
  }
  $conn->close(); ?>
</body>

</html>