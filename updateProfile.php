<?php
    
    session_start();
    
    require_once("connectSql.php");
    $first_name="";
    $username=$_SESSION['username'];
    
    $last_name="";
    $email="";
    $password="";
    $sql="select * from user_accounts where username='$username'";
    
    if($result=mysqli_query($link,$sql)){
    
        $row=mysqli_fetch_array($result);
        $first_name=$row["first_name"];
        $last_name=$row["last_name"];
        $email=$row["email"];
        $password=$row["password_hash"];
       
        
       
        

    }
    else{
        echo "error" . mysqli_error($link);
    }
    
    
    

?>
<!doctype html>
<html>
    <head>
        <link rel="stylesheet" href="static/css/bootstrap.min.css"/>
    </head>
    <body>
    <div class="container" style="max-width: 500px;">
            <h1>Transfer Form</h1>
            <form action="editValidation.php" method="post">
                <div class="form-group">
                    <label for="Fname">First Name:</label>
                   <input type='text'   class='form-control' id='Fname' value="<?php echo  $first_name ; ?>"  name='firstName'>
                </div>
                <div class="form-group">
                    <label for="Lname">Last Name:</label>
                    <input type="text" class="form-control" id="Lname" 
                    value="<?php echo  $last_name ; ?>" name="lastName">
                </div>
                <div class="form-group">
                    <label for="Uname">User Name:</label>
                    <input type="text" class="form-control" value="<?php echo  $username ; ?>" id="Uname"  name="username">
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="text" class="form-control" value="<?php echo  $email ; ?>" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="Ppass">Previous Password:</label>
                     <input type="password" class="form-control" id="Ppass" name="previousPassword"  >
                </div>
                <div class="form-group">
                    <label for="Npass">New Password:</label>
                    <input type="password"  class="form-control" id="Npass" name="newPassword">
                </div>
                <div class="form-group">
                    <label for="Cpass">Confirm Password:</label>
                    <input type="password" class="form-control" id="Cpass" name="conPassword">
                </div>
                
                
                
                <button type="submit" id="submit" class="btn btn-primary" >submit</button>
            </form>
            <br>
            <label id="error" style="color:red">BCD</label>
        </div>
    </body>
    <script>
        
        document.getElementById('updateForm').addEventListener('submit', function(event) {
    event.preventDefault();

    // Gather form data
    const formData = new FormData(event.target);

    // Send AJAX request to PHP script
    fetch('update_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok || response.headers.get('Content-Type') !== 'application/json') {
            throw new Error(`HTTP error ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        // Update the label with the response data
        document.getElementById('error').textContent = data.label_value;
        document.getElementById('error').style.color = data.error ? 'red' : 'green';
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
    
    </script>
</html>