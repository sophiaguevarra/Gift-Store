<?php
$price_string = "25";
$price_number = 10;
$total_price = $price_string + $price_number;

$rating_string = "4.9stars";
$numeric_rating = (float) $rating_string;

$available = "1";
$can_buy = $available + true;

$gift_name = "Teddy Bear";
$gift_id = 101;
$combined = $gift_name . $gift_id;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gift Store - Type Juggling</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <h1>Welcome to My Gift Store</h1>

    <h2>Price Conversion</h2>
    <p>String Price: <?= $price_string ?></p>
    <p>Number Added: <?= $price_number ?></p>
    <p>Total Price (String + Number): <?= $total_price ?></p>

    <h2>Rating Conversion</h2>
    <p>Original Rating (String): <?= $rating_string ?></p>
    <p>Numeric Rating After Conversion: <?= $numeric_rating ?></p>

    <h2>Boolean Conversion</h2>
    <p>Available (String '1'): <?= $available ?></p>
    <p>Availability + true: <?= $can_buy ?></p>

    <h2>String Concatenation</h2>
    <p>Gift Name: <?= $gift_name ?></p>
    <p>Gift ID: <?= $gift_id ?></p>
    <p>Concatenated Result: <?= $combined ?></p>

</body>
</html>
