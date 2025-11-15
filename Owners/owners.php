<?php
if ($_SERVER["REQUEST_METHOD"] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host, $username,$password,$db);
    if ($conn->connect_error){
        die ("Connection Error:".$conn->connect_error);
    }
    $ownerName = $_POST['ownerName'];
    $ownerAddress = $_POST['ownerAddress'];

    $sql = "INSERT INTO owners (ownerName, ownerAddress) VALUES ('$ownerName','$ownerAddress')";

    if ($conn->query($sql) === TRUE){
        echo "Created Successfully";
    } else {
        echo "Unable to create record: ". $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name  "viewport" content="width=device-width, initial-scale=1.0">
        <title>Owner Registration</title>
</head>
<body>
    <form action="" method="POST">
        <label for = "ownerName">Owner Name: </label>
        <input type = "text" id = 'ownerName' name = 'ownerName' required><br><br>
        
        <label for = "ownerAddress">Owner Address: </label>
        <input type = "text" id = 'ownerAddress' name = 'ownerAddress' required><br><br>

        <button type = "submit">Register Owner</button>
</form>
</body>
</html>