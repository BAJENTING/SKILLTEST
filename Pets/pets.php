<?php
if ($_SERVER["REQUEST_METHOD"] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host, $username, $password, $db);
    if ($conn->connect_error){
        die("Connection Error:". $conn->connect_error);
    }

    $petName = $_POST['petName'];
    $petType = $_POST['petType'];
    $ownerID = $_POST['ownerID'];

    $sql = "INSERT INTO pets (petName, petType, ownerID) VALUES ('$petName', '$petType', '$ownerID')";

    if ($conn->query($sql) === TRUE){
        echo "New pet record created successfully";
    } else {
        echo "Unable to create record: ". $conn->error;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name  "viewport" content="width=device-width, initial-scale=1.0">
        <title>Pet Registration</title>
</head>
<body>
    <form action="" method="POST">
        <label for = "petName">Pet Name: </label>
        <input type = "text" id = 'petName' name = 'petName' required><br><br>
        
        <label for = "petType">Pet Type: </label>
        <input type = "text" id = 'petType' name = 'petType' required><br><br>

        <label for = "ownerID">Owner ID: </label>
        <input type = "text" id = 'ownerID' name = 'ownerID' required><br><br>

        <button type = "submit">Register Pet</button>
</form>
</body>
</html>