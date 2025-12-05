<?php
$hots = "localhost";
$user = "root";
$pass = "";
$db   = "feedback_system";

$conn = mysqli_connect($hots, $user, $pass, $db);

if (!$conn) {
    die ("koneksi gagal: " . mysqli_connect_error());

}
?>
