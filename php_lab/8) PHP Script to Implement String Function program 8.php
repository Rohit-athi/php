<?php
$str = "Hello PHP";

echo strlen($str)."<br>";
echo strtoupper($str)."<br>";
echo strtolower($str)."<br>";
echo strrev($str)."<br>";
echo substr($str, 0, 5)."<br>";
echo str_replace("PHP", "World", $str)."<br>";
echo strpos($str, "PHP");
?>