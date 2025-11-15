<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $db = 'vet_management';

    $conn = new mysqli($host,$username, $password,$db);
    if ($conn->connect_error){
        die ("Connection Error: ".$conn->connect_error);
    }

    $vetID = $_POST['vetID'];
    $vetName = $_POST['vetName'];
    $specialty = $_POST['specialty'];
    $vetAddress = $_POST['vetAddress'];

    $sql = "UPDATE vets SET vetName = '$vetName', specialty = '$specialty', vetAddress = '$vetAddress' where vetID = '$vetID'";

    if($conn->query($sql) === TRUE){
        echo "Updated Successfully";
    } else {
        echo "Unable to update: ".$conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewpoint" content = "width=device-width, initail-scale=1.0">
        <title>Edit Veterinarian</title>
    </head>
<body>
    <form action = '' method='post'>
    <label for = "vetID">Vet ID:</label>
    <input type = "text" id = 'vetID' name = 'vetID' required><br><br>

    <label for = 'vetName'>Vet Name:</label>
    <input type = 'text' id = 'vetName' name = 'vetName' required><br><br>
    
    <label for = 'specialty'>Specialty</label>
    <input type = 'text' id = 'specialty' name = 'specialty' required><br><br>
    
    <label for = 'vetAddress'>Vet Address:</label>
    <input type = 'text' id = 'vetAddress' name= 'vetAddress' required><br><br>

    <button type='submit'>Edit Veterinarian</button>
    </form>
</body>
</html>