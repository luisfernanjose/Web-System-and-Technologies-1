
<!DOCTYPE html>
<html>
<head>
    <title>Activity 1</title>
</head>
<body>

    <form method="GET">
        Enter a number: <input type="number" name="number" required>

        <button type="submit">Submit</button>
    </form>
    <?php
    $number= $_GET ['number'] ?? 0;

    if($number > 0){
        echo "$number is positive. <br>";

        if($number % 2 == 0) {
            echo "$number is even.";
        } else {
            echo "$number is odd.";
        }
    } else if($number < 0){
        echo "$number is negative.";
    } else {
        echo "$number is zero.";
    }
    ?>
</body>
</html>

