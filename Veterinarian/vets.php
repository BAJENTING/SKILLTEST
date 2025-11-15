<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host, $username, $password, $db);
    if ($conn->connect_error){
        die ("Connection Error: ".$conn->connect_error);
    }

    $vetName = $_POST['vetName'];
    $specialty = $_POST['specialty'];
    $vetAddress = $_POST['vetAddress'];

    $sql = "INSERT INTO vets (vetName, specialty, vetAddress) VALUES ('$vetName','$specialty','$vetAddress')";
    if ($conn->query($sql) === TRUE) {
        echo "Added Successfully";
    } else {
        echo "Unable to add:".$conn->error;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang='en'>
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewpoint" content = "width = device-width, initial-scale = 1.0">
        <title> Add Veterinarian </title>
    </head>
<body>
    <form action = "" method= "post">
        <label for = "vetName">Veterinarian Name:</label>
        <input type = "text" id = "vetName" name = "vetName" required> <br><br>

        <label for = "specialty">Specialty:</label>
        <input type = "text" id = "specialty" name = "specialty" required><br><br>

        <label for = "vetAddress">Veterinarian Address:</label>
        <input type = "text" id = "vetAddress" name = "vetAddress" required><br><br>

        <button type="submit">Add Veterinarian</button>
    </form>
</body>
</html>