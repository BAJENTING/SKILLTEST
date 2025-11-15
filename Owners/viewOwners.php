<?php
  $host = 'localhost';
  $username = 'root';
  $password = '';
  $db = 'vet_management';

  $conn = new mysqli($host, $username, $password, $db);
  if ($conn->connect_error){
    die ("Connection Error:".$conn->connect_error);
  }
  $sql = "SELECT * FROM owners";
  $result = $conn->query($sql);
  
  $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name  "viewport" content="width=device-width, initial-scale=1.0">
        <title>View Owners</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Owner ID</th>
            <th>Owner Name</th>
            <th>Owner Address</th>
        </tr>
        <?php
        if ($result->num_rows > 0){
            while ($row = $result->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$row['ownerID']."</td>";
                echo "<td>".$row['ownerName']."</td>";
                echo "<td>".$row['ownerAddress']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No owners found</td></tr>";
        }
        ?>
    </table>
</body>
</html>