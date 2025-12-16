<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Basics - Simple Exercises</title>
  <style>
    body { font-family: Arial; margin: 40px; }
    h2 { color: #2c3e50; border-bottom: 2px solid #3498db; }
    pre { background: #f4f4f4; padding: 10px; }
  </style>
</head>
<body>

<h1>PHP Basics – Simple Exercises</h1>

<?php
// Part 1: Functions
function greetUser($name) { return "Hello, $name!"; }
echo "<h2>Part 1: Functions</h2>";
echo greetUser("Kemu") . "<br>";

function calculateArea($l, $w) { return $l * $w; }
echo "Area of 5x10 = " . calculateArea(5,10) . "<br>";

// Part 2: Strings
echo "<h2>Part 2: Strings</h2>";
$str = "Full Stack Development with PHP";
echo "Length: " . strlen($str) . "<br>";
echo "Words: " . str_word_count($str) . "<br>";
echo "Reverse: " . strrev($str) . "<br>";
echo "Replace: " . str_replace("PHP","Java",$str) . "<br>";

$fruits = explode(",", "apple,banana,grape");
echo "<ul>";
foreach($fruits as $f) echo "<li>$f</li>";
echo "</ul>";
echo "Implode: " . implode(" | ", $fruits) . "<br>";

$danger = "<script>alert('hack');</script>";
echo "Safe: " . htmlspecialchars($danger) . "<br>";

// Part 3: File Handling
echo "<h2>Part 3: File Handling</h2>";
$file = "note.txt";
file_put_contents($file, "First line\nSecond line\n");
echo "File written.<br>";
echo "<pre>" . file_get_contents($file) . "</pre>";
file_put_contents($file, "Appended line\n", FILE_APPEND);
echo "After append:<br><pre>" . file_get_contents($file) . "</pre>";

// Part 4: Error Handling
echo "<h2>Part 4: Error Handling</h2>";
try {
  $x = 0;
  if ($x==0) throw new Exception("Division by zero!");
  echo 10/$x;
} catch(Exception $e) {
  echo "<span style='color:red'>" . $e->getMessage() . "</span>";
}

// Bonus: Contact Logger
echo "<h2>Bonus: Contact Logger</h2>";
$name="John"; $email="john@example.com"; $msg="Hello!";
$line = date("Y-m-d H:i:s").",$name,$email,$msg\n";
file_put_contents("contacts.csv",$line,FILE_APPEND);
echo "Contact saved.<br>";

if(file_exists("contacts.csv")){
  echo "<pre>" . htmlspecialchars(file_get_contents("contacts.csv")) . "</pre>";
}
?>

</body>
</html>