<html>
<head>
  <title>String Input</title>
</head>
<body>

<form method="get" action="">
  Enter a String:
  <input type="text" name="user_string" required>
  <input type="submit" value="Submit">
</form>

<?php
if (isset($_GET['user_string'])) {
    $input = htmlspecialchars($_GET['user_string']);
    echo "You entered: " . $input;
}
?>

</body>
</html>