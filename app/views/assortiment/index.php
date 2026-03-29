<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht producten uit het assortiment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <a href="/" class="back-link">← Terug naar home</a>

    <h1>Overzicht producten uit het assortiment</h1>

    <form method="GET" class="filter-bar">
        <input type="hidden" name="controller" value="assortiment">

        <label for="startdatum">Startdatum:</label>
        <input
            type="date"
            name="startdatum"
            id="startdatum"
            value="<?= htmlspecialchars($startdatum); ?>"
        >

        <label for="einddatum">Einddatum:</label>
        <input
            type="date"
            name="einddatum"
            id="einddatum"
            value="<?= htmlspecialchars($einddatum); ?>"
        >

        <button type="submit">Maak selectie</button>
    </form>

    <?php if (!empty($errors)): ?>
        <div class="empty-message">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>

    <?php elseif (!empty($producten)): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Naam leverancier</th>
                        <th>Contactpersoon</th>
                        <th>Stad</th>
                        <th>Productnaam</th>
                        <th>Einddatum levering</th>
                        <th>Verwijder</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($producten as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['LeverancierNaam']); ?></td>
                            <td><?= htmlspecialchars($product['ContactPersoon']); ?></td>
                            <td><?= htmlspecialchars($product['Stad'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($product['ProductNaam']); ?></td>
                            <td><?= htmlspecialchars($product['EinddatumLevering']); ?></td>
                            <td>
                                <a
                                    class="delete-link"
                                    href="?controller=assortiment&action=product&id=<?= $product['ProductId']; ?>"
                                >✖</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totaalPaginas > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totaalPaginas; $i++): ?>
                    <a
                        class="<?= $i === $page ? 'active' : ''; ?>"
                        href="?controller=assortiment&startdatum=<?= urlencode($startdatum); ?>&einddatum=<?= urlencode($einddatum); ?>&page=<?= $i; ?>"
                    >
                        <?= $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-message">
            <?= htmlspecialchars($melding); ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>