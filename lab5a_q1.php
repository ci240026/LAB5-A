<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Fatin Nur Arishah Binti Muhamad Sahharizal";
        $matrix = "CI240026";
        $course = "Banchelor of Computer Science (Information Security) With Honours";
        $year = "Year 2";
        $address = "Jalan Bermi, Kampung Dato Abdul Rahman Yassin";
    ?>

    <table>
         <table border="1">
        <tr>
            <td><b>NAME</b></td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
            <td><b>MATRIX.NO</b></td>
            <td><?php echo "$matrix"; ?></td>
        </tr>
        <tr>
            <td><b>COURSE</b></td>
            <td><?php echo "$course"; ?></td>
        </tr>
        <tr>
            <td><b>YEAR OF STUDY</b></td>
            <td><?php echo "$year"; ?></td>
        </tr>
        <tr>
            <td><b>ADDRESS</b></td>
            <td><?php echo "$address"; ?></td>
        </tr>
    </table>
    
</body>
</html>
