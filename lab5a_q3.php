<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        // Function to calculate area of rectangle
        function calculateArea($width, $height) {
            $area = $width * $height;
            return $area;
        }

        // Example values
        $width = 4;
        $height = 2;

        // Call the function and store the result
        $area = calculateArea($width, $height);

        // Display the result
        echo "<b>The area of a rectangle with a width of $width and $height is $area</b>";
    ?>
</body>
</html>
