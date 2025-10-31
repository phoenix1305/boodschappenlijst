<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/style/styles.css">
    <title>Create Item</title>
</head>
<body>
    
    <?php require 'partials/nav.php'; ?>

    <h2>Voeg een nieuw item toe</h2>
    <form action="" method="post">
        <label for="name">Naam:</label>
        <input type="text" id="name" name="name"><br>

        <?php if (isset($errors['name'])) : ?>
                <p style="color: red; font-size: 12px;"><?= $errors['name'] ?></p>
        <?php endif; ?>

        <label for="unit_price">Stuksprijs:</label>
        <input type="number" step="0.01" id="unit_price" name="unit_price"><br>

        <?php if (isset($errors['unit_price'])) : ?>
            <p style="color: red; font-size: 12px;"><?= $errors['unit_price'] ?></p>
        <?php endif; ?>

        <label for="quantity">Aantal:</label>
        <input type="number" id="quantity" name="quantity"><br>

        <?php if (isset($errors['quantity'])) : ?>
            <p style="color: red; font-size: 12px;"><?= $errors['quantity'] ?></p>
        <?php endif; ?>

        <input type="submit" value="Opslaan">
    </form>
</body>
</html>