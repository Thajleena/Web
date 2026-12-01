<!DOCTYPE html>
<html>
<head>
<title>Array Sorting</title>
<style>
    body {
        font-family: Arial;
        background-color: #fff8e7;
        text-align: center;
        padding: 30px;
    }

    .container {
        background: white;
        width: 50%;
        margin: auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 3px 10px #aaa;
    }

    h2 {
        color: green;
    }

    h3 {
        color: #2980b9;
    }

    p {
        background: #e8f5e9;
        padding: 10px;
        border-radius: 5px;
    }
</style>
</head>
<body>

<?php
$students = array("Anu","Rahul","Meera","Arjun","Diya");

echo "<div class='container'>";
echo "<h2>PHP Array Sorting</h2>";

echo "<h3>Original Array</h3>";
echo "<p>";
print_r($students);
echo "</p>";

asort($students);
echo "<h3>Ascending Order</h3>";
echo "<p>";
print_r($students);
echo "</p>";

arsort($students);
echo "<h3>Descending Order</h3>";
echo "<p>";
print_r($students);
echo "</p>";

echo "</div>";
?>

</body>
</html>

