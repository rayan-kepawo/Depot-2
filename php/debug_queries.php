<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "uhambo_voyages";

$conn = mysqli_connect($host, $user, $password, $db);
$sql = "DESCRIBE reservations";
$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "\n";
}
?>
