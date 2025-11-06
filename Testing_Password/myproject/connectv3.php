<?php
$servername ="localhost";
$username="root";
$password="";
$database="login";
 
// creates connection with xamp
$conn = mysqli_connect($servername, $username, $password, $database) or die("Unable to connect");

// Checks if connection is established
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Database built successfully!";


// Saves data onto the database(xampp)
if (isset($_POST['save'])) {
    $Name = $_POST['Name'];
    $Password = $_POST['Password'];
    $Email = $_POST['Email'];



    $sql = "INSERT INTO users (Name, Password, Email) VALUES ('$Name', '$Password','$Email')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Data saved successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error saving data: " . mysqli_error($conn) . "</p>";
    }
}
// Delete Data from the table
if  (isset($_POST['delete'])) {
    $id = $_POST['id'];

    if (!empty($id)) {
        $sql = "DELETE FROM users WHERE id ='$id'";

        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:green;'>Data Deleted!</p>";
        } else {
            echo "<p style='color:red;'>Error Data cannot be deleted: " . mysqli_error($conn) . "</p>";
        }

    } else {
        echo "<p style='color:red;'>Enter valid</p>";
    }
}
?>


<!-- HTML side(form) -->
<!DOCTYPE html>
<html>
<head>
    <title>Data To Database</title>
    <style>
        .buttonMaxxing {
            width:  75px;
            height: 60px;
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Student's Details</h1>
    <!-- after pressing submit it sends the data to PHP if statment -->
    <form method="POST" action="">
        <!-- first Input -->
     <label>Name:</label><br>
     <input type = "text"  name="Name"  placeholder="Enter your name" required><br><br>
     <!-- Second Input -->
      <label>Password:</label><br>
     <input type = "password" name="Password"  placeholder="Enter your password" required><br><br>
     <!-- Third Input -->
     <label>Email:</label><br>
     <input type="email" name="Email" placeholder="Enter your email addres" required><br><br>
     <!-- buttons activates the php side by going to  Form method which then goes to PHP if statment-->
     <input class="buttonMaxxing" type="submit"  name="save" value="Save Data">
    </form>


    <Form method="POST" action="">
     <label>Delete Record from Database</label><br>
     <input type="number" name="id"  required><br><br>

     <input type="submit"  name="delete" value="Delete Data">
    </form>
</body>
</html>
