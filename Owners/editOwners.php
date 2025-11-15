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
      $ownerID = $_POST['ownerID'];
        $ownerName = $_POST['ownerName'];
        $ownerAddress = $_POST['ownerAddress'];

        $sql = "UPDATE owners SET ownerName='$ownerName', ownerAddress='$ownerAddress' WHERE ownerID=$ownerID";

        if ($conn->query($sql) === TRUE){
            echo "Record updated successfully";
        } else {
            echo "Error updating record: ". $conn->error;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name  "viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Owner</title>
</head>
<body>
    <form action="" method="POST">
        <label for = "ownerID">Owner ID: </label>
        <input type = "text" id = 'ownerID' name = 'ownerID' required><br><br>
        
        <label for = "ownerName">Owner Name: </label>
        <input type = "text" id = 'ownerName' name = 'ownerName' required><br><br>

        <label for = "ownerAddress">Owner Address: </label>
        <input type = "text" id = 'ownerAddress' name = 'ownerAddress' required><br><br>

        <button type = "submit">Update Owner</button>
</form>
</body>
</html>
