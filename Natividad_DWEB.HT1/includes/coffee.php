<?php
$user = 'Mark';
$greet = 'Hello';

if ($user != ''){
    $greet = 'Welcome back, ' . $user;
}

$product = 'Espresso Roast';
$cost = 10;
$totals = [];

for ($i = 1; $i <= 15; $i++){
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}

?>
<?php include 'header.php'; ?>

    <p><?= $greet ?></p>
    <h2><?= strtoupper($product) ?> DISCOUNTS</h2>

    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
        <?php foreach ($totals as $quantity => $price): ?>
            <tr>
                <td><?= $quantity . 'pack' . ($quantity == 1 ? '' : 's') ?></td>
                <td>$<?= number_format($price, 2) ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
<?php include 'footer.php'; ?>
