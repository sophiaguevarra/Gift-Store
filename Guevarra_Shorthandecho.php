<?php
$name = "Gift Lover"; 
$favorites = ["Teddy Bear", "Perfume Set", "Personalized Mug"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Gift Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <h1>Welcome to My Gift Store</h1>

    <h2>FEATURED GIFT DETAILS</h2>

    <p>Hello <?= $name ?>, your favorite gift is 
        <strong><?= $favorites[0] ?></strong>.
    </p>

    <h2>Top Gift Picks</h2>
    <ul>
        <li><?= $favorites[0] ?></li>
        <li><?= $favorites[1] ?></li>
        <li><?= $favorites[2] ?></li>
    </ul>

    <h2>GIFT HIGHLIGHTS</h2>

    <table>
        <tr>
            <th>Gift Type</th>
            <th>Price</th>
            <th>Popularity</th>
            <th>Customer Rating</th>
        </tr>

        <tr>
            <td><?= $favorites[0] ?></td>
            <td>$25</td>
            <td>93%</td>
            <td>4.9</td>
        </tr>

        <tr>
            <td><?= $favorites[1] ?></td>
            <td>$42</td>
            <td>88%</td>
            <td>4.7</td>
        </tr>

        <tr>
            <td><?= $favorites[2] ?></td>
            <td>$18</td>
            <td>85%</td>
            <td>4.6</td>
        </tr>
    </table>

    <footer>
        <p>Thank you for choosing My Gift Store, <?= $name ?>!  
        May your day be filled with surprises</p>
    </footer>

</body>
</html>
