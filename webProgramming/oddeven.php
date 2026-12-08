<!DOCTYPE html>
<html>
<head>
    <title>Odd or Even Checker</title>
</head>
<body>

    <h2>Check Odd or Even</h2>
    <form method="get">
        Enter a number: <input type="number" name="num" required>
        <input type="submit" value="Check">
    </form>

    <br>

    <?php
    if (isset($_GET['num'])) {
        $num = $_GET['num'];

        if ($num % 2 == 0) {
            echo "<strong>$num</strong> is an even number.";
        } else {
            echo "<strong>$num</strong> is an odd number.";
        }
    }
    ?>

</body>
</html>

