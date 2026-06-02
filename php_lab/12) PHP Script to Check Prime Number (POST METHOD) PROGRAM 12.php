<html>
<head>
  <title>Prime Number Check</title>
</head>
<body>

<form method="post" action="">
  Enter a number:
  <input type="number" name="number" required>
  <input type="submit" value="Check">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num = $_POST['number'];

    if ($num <= 1) {
        echo "$num is not a prime number.";
    } else {

        $isPrime = true;

        for ($i = 2; $i <= sqrt($num); $i++) {
            if ($num % $i == 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            echo "$num is a prime number.";
        } else {
            echo "$num is not a prime number.";
        }
    }
}
?>

</body>
</html>