<?php
include 'connect.php';

$sql = "SELECT * FROM attendance";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"]. " - Name: " . $row["username"]. " - Status: " . $row["status"]. " - Date: " . $row["date"]. "<br>";
    }
} else {
    echo "0 results";
}
$conn->close();
?>
