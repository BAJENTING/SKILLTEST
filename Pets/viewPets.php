<?php
$host = 'localhost';
$username = 'root';
$password = '';
$db = 'vet_management';

$conn = new mysqli($host, $username,$password,$db);
if ($conn->connect_error){
    die ("Connection Error: ".$conn->connect_error);
}

$sql = "SELECT * FROM pets";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content="width=device-width, initial scale = 1.0">
        <title> View Pets </title>
    </head>
<body>
    <table border = 1>
        <tr>
            <th>Pet ID:</th>
            <th>Pet Name: </th>
            <th>Pet Type: </th>
            <th>Owner ID: </th>
        </tr>
        <?php
            if ($result->num_rows > 0){
                while ($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['petID']."</td>";
                    echo "<td>".$row['petName']."</td>";
                    echo "<td>".$row['petType']."</td>";
                    echo "<td>".$row['ownerID']."</td>";
                }
            } else {
                echo "<tr><td colspan = '3'> No pets found</td></tr>";  
            }
        ?>
    </table>
</body>
</html>