<?php include 'Santos_main.php';?>

<?php
$products = [
    'Sennheiser' => 7000,
    'Sony' => 6000,
    'Audio Technica' => 8000,
];
?>
<h2>Price List</h2>
<table>
    <tr>
        <th>Item</th>
        <th>Price</th>
    </tr>
    <?php foreach ($products as $item => $price) {?>
        <tr>
            <td><?= $item?></td>
            <td><?= $price?></td>
        </tr>
    <?php }?>
</table>

<?php include 'Santos_Footer.php';?>