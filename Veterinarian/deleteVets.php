<?php
if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host, $username, $password,$db);
    if ($conn->connect_error){
        die ("Connection Error".$conn->connect_error);
    }

    $vetID = $_POST['vetID'];

    $sql = "DELETE FROM vets WHERE vetID = '$vetID'";
    if ($conn->query($sql) === TRUE) {
        echo "Deleted Successfully";
    } else {
        echo "Unable to delete: ".$conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang = "en">
<head>
    <meta charset = "UTF-8">
    <meta name = "viewpoint" content = "width=device-width, initial-scale = 1.0">
    <title>Delete Veterinarian</title>
</head>
<body>
    <form action = "" method = "post">
    <label for = "vetID">Vet ID:</label>
    <input type = "text" id = "vetID" name = "vetID" required><br><br>

    <button type = "submit">Delete Veterinarian</button>
    <button type = "reset">Cancel</button>
</body>
</html>