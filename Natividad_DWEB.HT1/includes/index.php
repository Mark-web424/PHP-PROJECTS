<?php
$username = 'Mark';
$pagbati = 'Hello ' . $username;

$offer = ['Espresso Roast', 5, 25, 20];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>

<?php include 'header.php'; ?>

    <div class ="circle-badge">Save $<?= $saving ?></div>

    <h2>MULTI-BUY OFFER</h2>
    <p><?= $pagbati ?></p>
    <p>
        Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer_price ?>
        (usual price $<?= $reg_price ?>)
    </p>

<?php include 'footer.php'; ?>
