<!doctype html>
<html>
<head>
   <title> Get method Form </title>
</head>
<body>

<h2> Simple Form (GET Method) </h2>

<form method="get" action="">
  Name: <input type="text" name="name" required> <br> <br>
  Age : <input type="number" name="age" required> <br> <br>
  <input type="submit" value="submit">
</form>

<?php
if (isset($_GET['name']) && isset($_GET['age'])) {
 
 $name = htmlspecialchars($_GET['name']);
 $age = htmlspecialchars($_GET['age']);

 echo "<h3> Form Data Received:</h3>";
 echo "Name: " . $name . "<br>";
 echo "Age: " . $age . "<br>";
}
?>

</body>
</html>