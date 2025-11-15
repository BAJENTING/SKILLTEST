<?php
if ($_SERVER["REQUEST_METHOD"] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';
    
    $conn = new mysqli($host, $username, $password, $db);
    if ($conn->connect_error){
        die ("Connection Error:".$conn->connect_error);
    }

    $petID = $_POST['petID'];
    $petName = $_POST['petName'];
    $petType = $_POST['petType'];

    $sql = "UPDATE pets SET petName = '$petName', petType = '$petType' WHERE petID = '$petID'";

    if($conn->query($sql) === TRUE){
        echo "Updated Successfully";
    } else {
        echo "Error Updating Record".$conn->error;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width", inital-scale="1.0">
        <title>Edit Pets</title>
    </head>
<body>
    <form action = "" method="post">
        <label for = "petID"> Pet ID: </label>
        <input type = "text" id = "petID" name = "petID" required><br><br>

        <label for = "petName"> Pet Name: </label>
        <input type = "text" id = "petName" name = "petName" required> <br><br>

        <label for = "petType"> Pet Type: </label>
        <input type = "text" id = "petType" name = "petType" required><br><br>

        <button type = "submit"> Update Pet</button>
    </form>
</body>
</html>