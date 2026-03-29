<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <a href="?controller=assortiment" class="back-link">← Terug naar overzicht</a>

    <h1>Product</h1>

    <?php if (!empty($errors)): ?>
        <div class="empty-message">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php elseif ($product): ?>

        <?php if (!empty($melding)): ?>
            <div class="<?= $meldingType === 'success' ? 'success-message' : 'error-message'; ?>">
                <?= htmlspecialchars($melding); ?>
            </div>
        <?php endif; ?>

        <div class="product-card">
            <table>
                <tbody>
                    <tr>
                        <th>Naam Product:</th>
                        <td><?= htmlspecialchars($product['ProductNaam']); ?></td>
                    </tr>
                    <tr>
                        <th>Barcode:</th>
                        <td><?= htmlspecialchars($product['Barcode']); ?></td>
                    </tr>
                    <tr>
                        <th>Bevat gluten</th>
                        <td><?= htmlspecialchars($product['BevatGluten']); ?></td>
                    </tr>
                    <tr>
                        <th>Bevat gelatine</th>
                        <td><?= htmlspecialchars($product['BevatGelatine']); ?></td>
                    </tr>
                    <tr>
                        <th>Bevat AZO-kleurstof</th>
                        <td><?= htmlspecialchars($product['BevatAZOKleurstof']); ?></td>
                    </tr>
                    <tr>
                        <th>Bevat lactose</th>
                        <td><?= htmlspecialchars($product['BevatLactose']); ?></td>
                    </tr>
                    <tr>
                        <th>Bevat soja</th>
                        <td><?= htmlspecialchars($product['BevatSoja']); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <form method="POST" action="?controller=assortiment&action=verwijderen" class="delete-form">
            <input type="hidden" name="productId" value="<?= htmlspecialchars($product['ProductId']); ?>">
            <button type="submit" class="delete-button">Verwijder</button>
        </form>

    <?php endif; ?>
</div>

</body>
</html>