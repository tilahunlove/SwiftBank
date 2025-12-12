<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "swift_bank";


$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "SELECT * FROM transfer_records"; 
$result = $conn->query($sql); ?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>Transactions</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
  </head>
  <body>
    <div class="container my-5">
      <h1 class="text-center mb-5">Transactions</h1>

      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Sender Account</th>
            <th>Receiver Account</th>
            <th>Amount</th>
            <th>Reason</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
        if (!empty($result) && $result->num_rows > 0) { 
          if($result->fetch_assoc()) {
             echo "<tr>";
              echo " <td>" . $result["id"] . "</td>"; 
              echo "<td>" . $result["sender_acc_no"] . "</td>"; echo "
            <td>" . $result["receiver_acc_no"] . "</td>
            "; echo "
            <td>" . number_format($result["bank_accountsamount"], 2) . "</td>
            "; echo "
            <td>" . $result["transaction_reason"] . "</td>
            "; echo "
            <td>
              " . date("Y-m-d H:i:s", strtotime($result["transfer_date"])) . "
            </td>
            "; echo "
          </tr>
          "; } } else { 
            echo " <tr>";
            echo "<td colspan='6'>No records found</td>";
          echo "</tr>"; 
          } ?>
        </tbody>
      </table>
    </div>
  </body>
</html>

<?php

$conn->close(); ?>
