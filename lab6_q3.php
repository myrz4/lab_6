<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lab 6 - Q3</title>
</head>
<body>

<?php
function calculateArea($width, $height) {
    return $width * $height;
}

$w = 4;
$h = 2;
$area = calculateArea($w, $h);

echo "<b>The area of a rectangle with a width of $w and $h is $area</b>";
?>

</body>
</html>