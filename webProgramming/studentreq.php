<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

    <h2>Enter Student Details</h2>
    <form method="post" action="">
        Student ID: <input type="text" name="id" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Date of Birth: <input type="date" name="dob" required><br><br>
        Address: <textarea name="address" required></textarea><br><br>
        Gender: 
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female<br><br>
        
        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    if (isset($_REQUEST['submit'])) {
        $id      = $_REQUEST['id'];
        $name    = $_REQUEST['name'];
        $dob     = $_REQUEST['dob'];
        $address = $_REQUEST['address'];
        $gender  = $_REQUEST['gender'];

        echo "<h3>Submitted Details:</h3>";
        echo "Student ID: " . $id . "<br>";
        echo "Name: " . $name . "<br>";
        echo "Date of Birth: " . $dob . "<br>";
        echo "Address: " . $address . "<br>";
        echo "Gender: " . $gender . "<br>";
    }
    ?>

</body>
</html>

