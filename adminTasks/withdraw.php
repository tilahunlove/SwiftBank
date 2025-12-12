<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>Withdraw</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
  </head>
  <body>
    <div class="container my-5">
      <h1 class="text-center mb-5">Withdraw</h1>
     
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <div class="form-group">
          <label for="customerId">Customer ID</label>
          <input
            type="text"
            class="form-control"
            id="customerId"
            name="customerId"
            required
          />
        </div>
        <div class="form-group">
          <label for="amount">Amount</label>
          <input
            type="number"
            class="form-control"
            id="amount"
            name="amount"
            step="0.01"
            required
          />
        </div>
        <button type="submit" class="btn btn-danger">Withdraw</button>
      </form>
    </div>
     <?php
        // Connect to the database
        $servername = "localhost";
        $username = "root";
        $password = "Asfawpassword";
        $dbname = "swift_bank";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }

        // Handle form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $customerId = $_POST["customerId"];
          $amount = $_POST["amount"];

          // Validate the input
          if ($amount <= 0) {
            echo "<div class='alert alert-danger'>Invalid amount. Please try again.</div>";
          } else {
            // Find the account for the given customer ID
            $sql = "SELECT * FROM bank_accounts WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $customerId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
              $row = $result->fetch_assoc();
              $balance = $row["balance"];

              // Check if the withdrawal can be made
              if ($balance < $amount) {
                echo "<div class='alert alert-danger'>Insufficient funds. Please try again.</div>";
              } else {
                // Update the account balance
                $newBalance = $balance - $amount;
                $sql = "UPDATE bank_accounts SET balance = ?, updated_at = NOW() WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("di", $newBalance, $row["id"]);
                $stmt->execute();

                echo "<div class='alert alert-success'>Withdrawal successful. New balance: $" . $newBalance . "</div>";
              }
            } else {
              echo "<div class='alert alert-danger'>Account not found for the given customer ID.</div>";
            }
          }
        }
      ?>
  </body>
</html>