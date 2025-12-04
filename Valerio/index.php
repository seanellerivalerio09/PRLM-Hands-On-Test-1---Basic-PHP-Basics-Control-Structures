<?php 
    $user = "Sean Elleri";
    $pagbati = "Hello, " . $user;
    $offer = ["Chocolates", 3, 200, 80];
    $reg_price = $offer[1] * $offer[2];
    $offer_price = $offer[1] * $offer[3];
    $saving = $reg_price - $offer_price;

    require "DWEBPrelim/includes/header.php";
?>
        <h2><?= $pagbati?></h2>
        
        <div class="saving">
            <p><b><center>You can save PHP <?= $saving?></center></b></p>
        </div>

        <p>To get a discount, you must purchase <?= $offer[1]?> <?= $offer[0]?> in total.</p>
        <p>Here's the <b>DISCOUNTED PRICE</b> that you can get!</p>
        <br>
        <p><b>DISCOUNTED PRICE:</b> PHP <?= $offer_price?></p>
        <p><b>ORIGINAL PRICE:</b> PHP <?= $reg_price?></p>
<?php 
    include "DWEBPrelim/includes/footer.php";
?>
