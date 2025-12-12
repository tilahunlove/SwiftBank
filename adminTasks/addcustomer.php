<?php
// Database connection details 
$servername = "localhost"; 
$username = "root"; 
$password = "Asfawpassword"; 
$database = "swift_bank";

// Create connection 
$conn = new mysqli($servername, $username, $password, $database); 

// Check connection 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data 
    $firstName = $_POST["firstName"]; 
    $lastName = $_POST["lastName"]; 
    $email = $_POST["email"]; 
    $username = $_POST["username"]; 
    $password = $_POST["password"]; 
    $accountType = $_POST["accountType"]; 

    // Insert data into the user_accounts table 
    $sql = "INSERT INTO user_accounts (account_type, first_name, last_name, email, username, password_hash, role) VALUES (?, ?, ?, ?, ?, ?, 'customer')"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("ssssss", $accountType, $firstName, $lastName, $email, $username, $password);

    if ($stmt->execute()) {
        // Get the user_id of the newly created user 
        $user_id = $conn->insert_id; 

        // Generate a unique account number
        $account_number = mt_rand(100000000, 999999999); 

        // Insert data into the bank_accounts table 
        $sql = "INSERT INTO bank_accounts (user_id, account_number, balance, created_at, updated_at) VALUES (?, ?, 50000.00, NOW(), NOW())";
        $stmt = $conn->prepare($sql); 
        $stmt->bind_param("is", $user_id, $account_number); 

        if ($stmt->execute()) {
            echo "Customer added successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error; 
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error; 
    }

    $stmt->close(); 
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Add Customer</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <div class="form-group">
                <label for="firstName">First Name:</label>
                <input type="text" class="form-control" id="firstName" name="firstName" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name:</label>
                <input type="text" class="form-control" id="lastName" name="lastName" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="accountType">Account Type:</label>
                <select class="form-control" id="accountType" name="accountType" required>
                    <option value="">Select Account Type</option>
                    <option value="Student">Student</option>
                    <option value="Business">Business</option>
                    <option value="Government">Government</option>
                    <option value="Personal">Personal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Customer</button>
        </form>
    </div>
</body>
</html>