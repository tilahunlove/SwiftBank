

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>Remove Customer</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
  </head>
  <body>
    <div class="container my-5">
      <h1 class="text-center mb-5">Remove Customer</h1>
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
        <button type="submit" class="btn btn-danger">Remove Customer</button>
      </form>
    </div>
    <?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "swift_bank";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerId = $_POST["customerId"];

    // Delete the bank account associated with the customer
    $sql = "DELETE FROM bank_accounts WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();

    // Delete the customer from the user_accounts table
    $sql = "DELETE FROM user_accounts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<div class='alert alert-success'>Customer and associated bank account removed successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to remove the customer and associated bank account.</div>";
    }
}
?>
  </body>
</html>