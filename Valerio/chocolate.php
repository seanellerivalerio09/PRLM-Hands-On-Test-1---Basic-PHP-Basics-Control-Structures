<?php 
    $user = "Sean Elleri";
    $greet = "Hello";

    if ($user != "") {
        $greet = "Hello, " . $user;
    }
    $product = "Chocolate";
    $cost = 10;

    for ($i = 1; $i <= 15; $i++){
        $subtotal = $cost * $i;
        $discount = ($subtotal / 100) * ($i * 4);
        $totals[$i] = $subtotal - $discount; 
    }
    require "DWEBPrelim/includes/header.php";
?>
    <h2><?= $greet?></h2>
    <p><b>Product:</b> <?= $product?></p>

    <table>
        <tr>
            <th>Chocolate</th>
            <th>Price</th>
        </tr>
        <?php foreach ($totals as $quantity => $price) { ?>
        <tr>
            <td><?= $quantity ?> <?= ($quantity == 1) ? "pack" : "packs"?></td>
            <td>PHP <?= $price ?></td>
        </tr>
        <?php } ?>
    </table>
<?php 
    include "DWEBPrelim/includes/footer.php";
?>
