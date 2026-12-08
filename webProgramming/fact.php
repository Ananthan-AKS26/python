<!DOCTYPE html>
<html>
<head>
    <title>Factorial Calculator</title>
</head>
<body>

    <h2>Factorial Calculator</h2>
    <form method="post">
        Enter a number: <input type="number" name="num" min="0" required>
        <input type="submit" value="Calculate">
    </form>

    <br>

    <?php
    if (isset($_POST['num'])) {
        $num = $_POST['num'];
        $factorial = 1;

        if ($num < 0) {
            echo "Factorial is not defined for negative numbers.";
        } else {
            for ($i = 1; $i <= $num; $i++) {
                $factorial = $factorial * $i;
            }
            echo "Factorial of <strong>$num</strong> is <strong>$factorial</strong>.";
        }
    }
    ?>

</body>
</html>

