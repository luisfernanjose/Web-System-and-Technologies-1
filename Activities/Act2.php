<!DOCTYPE html>
<html>
<head>
    <title>Activity 2</title>
</head>
<body>

    <form method="GET">
        Enter total purchase: <input type="number" name="total" required>

        <button type="submit">Calculate</button>
    </form>

    <?php
    $total = $_GET['total'] ?? 0;

    if ($total < 50) {
        $discountRate = 0;
    } elseif ($total < 100) {
        $discountRate = 0.10;
    } elseif ($total < 200) {
        $discountRate = 0.15;
    } else {
        $discountRate = 0.20;
    }

    $discount = $total * $discountRate;
    $finalPrice = $total - $discount;

    if (isset($_GET['total'])) {
        echo "Original Price: P" . number_format($total, 2) . "<br>";
        echo "Discount Amount: P" . number_format($discount, 2) . "<br>";
        echo "Final Price: P" . number_format($finalPrice, 2);
    }
    ?>
</body>
</html>

