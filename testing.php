<?php
echo "VERSION 2 - ";
$conn = mysqli_connect("127.0.0.1", "root", "admin", "userdb",3307);
if (!$conn) {
    echo "FAILED: " . mysqli_connect_error();
} else {
    echo "SUCCESS";
}
?>