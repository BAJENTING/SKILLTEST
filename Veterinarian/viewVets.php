<?php
$host = 'localhost';
$username = 'root';
$password = '';
$db = 'vet_management';

$conn = new mysqli($host,$username,$password, $db);
if ($conn->connect_error){
    die ("Connection Error: ".$conn->connect_error);
}

$sql = "SELECT * FROM vets";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewpoint" content="width=device-width, initial-scale=1.0">
        <title>View Veterinarian</title>
    </head>
<body>
    <table border = 1>
        <tr>
            <th>Veterinarian ID</th>
            <th>Veterinarian Name</th>
            <th>Specialty</th>
            <th>Veterinarian Address</th>
        </tr>
        <?php
            if ($result->num_rows > 0){
                while ($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['vetID']."</td>";
                    echo "<td>".$row['vetName']."</td>";
                    echo "<td>".$row['specialty']."</td>";
                    echo "<td>".$row['vetAddress']."</td>";
                }
            } else {
                echo "<tr><td colspan = '3'>No records found</td></tr>";
            }
        ?>
    </table>
</body>
</html>