<?php

$hostname = "localhost";
$username = "root";
$password = "";
$db = "warungaverroes";

$conn = mysqli_connect($hostname, $username, $password, $db);

if ($conn) {
    echo "";
} else {
    echo "koneksi gagal";
}
