<?php
session_start();
$Collected_Username = $_POST["uname"];
if(isset($Collected_Username)) {
    $Collected_Password = $_POST["pwd"];
    $count = 0;
    $conn = mysqli_connect("127.0.0.1", "root", "admin", "userdb", 3307);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $sql = "SELECT ID, uname, password FROM users";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            if ($row["uname"]==$Collected_Username && $row["password"]==$Collected_Password) {
                $count++;
            }
        }
    }
    if($count==1) {
        $_SESSION["uname"] = $Collected_Username;
        header('Location: product.php');
      
    } else {
        header('Location: loginExample.php?message=Invalid Username or password');
        exit;
    }
    mysqli_close($conn);
} else {
    header('Location: loginExample.php?message=');
    exit;
}
?>