<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/style/styles.css">
    <title>Boodschappenlijst</title>
</head>

<body>
    <?php require 'partials/nav.php'; ?>
    <h1>Boodschappenlijst</h1>
    <table id="shoppinglist">
        <thead>
            <tr>
                <td><b>Product</b></td>
                <td><b>Prijs</b></td>
                <td><b>Aantal</b></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product["name"]  ?></td>
                    <td>€<?= $product["unit_price"] ?></td>
                    <td><?= $product["quantity"] ?></td>
                   </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="2"><b>Totaal</b></td>
                <td><b>€<?= $total ?></b></td>
            </tr>
        </tbody>
    </table>
</body>

</html>