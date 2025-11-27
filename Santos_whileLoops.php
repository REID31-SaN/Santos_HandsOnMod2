<?php include 'Santos_main.php';?>

<?php
$counter =  1;
$packs = 5;
$price = 1000;
?>

<h2>Headphone Prices</h2>
<p>
    <?php
    while($counter <= $packs){
        echo $counter;
        echo ' Headphone Price P';
        echo $price * $counter;
        echo '<br>';
        $counter++;
    }
    ?>
</p>

<?php include 'Santos_Footer.php';?>