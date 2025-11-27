<?php include 'Santos_main.php';?>

<?php
$price = 5000;
?>

<h2>
    Prices for bundles
</h2>

<p>
    <?php
    for ($i = 1; $i <= 10; $i++){
        echo $i;
        echo 'bundle cost $';
        echo $price * $i;
        echo '<br>';
    }
    ?>
</p>

<?php include 'Santos_Footer.php';?>