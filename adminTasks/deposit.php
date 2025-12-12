<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "Asfawpassword";
$database = "swift_bank";

// Create a new MySQLi connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the customer ID and amount from the form
    $customerId = $_POST["customerId"];
    $amount = $_POST["amount"];

    // Validate the input
    if (empty($customerId) || empty($amount) || $amount <= 0 || !is_numeric($customerId)) {
        echo "<div class='alert alert-danger'>Invalid input. Please try again.</div>";
    } else {
        try {
            // Find the account for the given customer ID
            $stmt = $conn->prepare("SELECT * FROM bank_accounts WHERE user_id = ?");
            $stmt->bind_param("i", $customerId);
            $stmt->execute();
            $result = $stmt->get_result();
            $account = $result->fetch_assoc();

            // If the account is not found, return an error
            if (!$account) {
                echo "<div class='alert alert-danger'>Account not found for the given customer ID.</div>";
                $conn->rollback();
            } else {
                // Update the account balance
                $newBalance = $account["balance"] + $amount;
                $stmt = $conn->prepare("UPDATE bank_accounts SET balance = ?, updated_at = NOW() WHERE id = ?");
                $stmt->bind_param("di", $newBalance, $account["id"]);
                $stmt->execute();

                // Commit the transaction
                $conn->commit();

                echo "<div class='alert alert-success'>Deposit successful. New balance: $newBalance</div>";
            }
        } catch (mysqli_sql_exception $e) {
            // Rollback the transaction in case of an error
            $conn->rollback();
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Deposit</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-5">Deposit</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <div class="form-group">
                <label for="customerId">Customer ID</label>
                <input type="text" class="form-control" id="customerId" name="customerId" required />
            </div>
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" step="0.01" required />
            </div>
            <button type="submit" class="btn btn-success">Deposit</button>
        </form>
    </div>
</body>
</html>