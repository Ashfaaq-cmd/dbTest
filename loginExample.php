<!DOCTYPE html>
<html>

<head>

  <style>
    p
    {
      color:red;
    }
    h2{
      position: relative;
      left: 40%;
    }
    form
    {
      background-color: lightblue;
      padding: 20px;
      border-radius: 10px;
      width: 300px;
      margin: auto;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 8px;
      margin: 5px 0;
      box-sizing: border-box;
    }
    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
    }
  </style>

</head>
<body>

<h2>HTML Form Login Page</h2>


<form action="process.php" method="POST">
  <label for="uname">UserName:</label><br>
  <input type="text" name="uname" required><br>
  <label for="password">Password:</label><br>
  <input type="password" name="pwd" required><br><br>
 
  <input type="submit" value="login">

<?php
 echo "<p>";
 echo $_GET["message"];
echo "</p>";
  ?>
</form> 
</body>
</html>

