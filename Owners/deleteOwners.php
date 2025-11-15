<?php
if ($_SERVER["REQUEST_METHOD"] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host, $username, $password, $db);
    if ($conn->connect_error){
        die ("Connection Error".$conn->connect_error);
    }

    $ownerID = $_POST['ownerID'];
    
    $deletePets = "DELETE FROM pets WHERE ownerID = '$ownerID'";
    $conn->query($deletePets);

    $sql = "DELETE FROM owners WHERE ownerID = '$ownerID'";
    if ($conn->query($sql) === TRUE) {
        echo "Owner deleted successfully";
    } else {
        echo "Error deleting owner: " . $conn->error;
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name  "viewport" content="width=device-width, initial-scale=1.0">
        <title>Delete Owner</title>
</head>
<body>
    <form action="" method="POST">
        <label for = "ownerID">Owner ID to Delete: </label>
        <input type = "text" id = 'ownerID' name = 'ownerID' required><br><br>
        <button type = "submit">Delete Owner</button>
</body>
</html>