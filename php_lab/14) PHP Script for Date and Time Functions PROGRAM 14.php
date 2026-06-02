<!DOCTYPE html>
<html>
<head>
    <title>PHP Date and Time Functions</title>
</head>
<body>

<h2>PHP Date and Time Functions</h2>

<?php
date_default_timezone_set("Asia/Kolkata");

echo "<h3>Current Date:</h3>";
echo date("d-m-Y");

echo "<h3>Current Time:</h3>";
echo date("h:i:s A");

echo "<h3>Full Date and Time:</h3>";
echo date("d-m-Y h:i:s A");

echo "<h3>Current Day:</h3>";
echo date("l");

echo "<h3>Current Month:</h3>";
echo date("F");

echo "<h3>Current Year:</h3>";
echo date("Y");

echo "<h3>Current Timestamp:</h3>";
echo time();

echo "<h3>Using mktime() Function:</h3>";
echo date("d-m-Y", mktime(0, 0, 0, 12, 25, 2026));

echo "<h3>Using strtotime() Function:</h3>";
echo date("d-m-Y", strtotime("+10 days"));
?>

</body>
</html>