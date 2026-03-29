<?php

require_once __DIR__ . '/../app/core/Validator.php';

$tests = [];

// Test 1: geldig datumbereik
$errors1 = Validator::validateDateRange('2024-05-01', '2024-06-01');
$tests[] = [
    'naam' => 'Test 1 - Geldig datumbereik',
    'status' => empty($errors1) ? 'GESLAAGD' : 'GEFAALD',
    'details' => empty($errors1)
        ? 'Geldig datumbereik is correct geaccepteerd.'
        : 'Er waren onverwachte fouten gevonden.'
];

// Test 2: ongeldige datumvolgorde
$errors2 = Validator::validateDateRange('2024-06-02', '2024-06-01');
$tests[] = [
    'naam' => 'Test 2 - Startdatum later dan einddatum',
    'status' => !empty($errors2) ? 'GESLAAGD' : 'GEFAALD',
    'details' => !empty($errors2)
        ? 'Ongeldige datumvolgorde is correct afgekeurd.'
        : 'Er had een foutmelding moeten komen.'
];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Unit Tests Assortiment</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { color: #1d3557; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .ok { color: green; font-weight: bold; }
        .bad { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Resultaat Unit Tests (Opdracht 6)</h1>

    <table>
        <tr>
            <th>Test</th>
            <th>Status</th>
            <th>Details</th>
        </tr>

        <?php foreach ($tests as $test): ?>
            <tr>
                <td><?= htmlspecialchars($test['naam']) ?></td>
                <td class="<?= $test['status'] === 'GESLAAGD' ? 'ok' : 'bad' ?>">
                    <?= htmlspecialchars($test['status']) ?>
                </td>
                <td><?= htmlspecialchars($test['details']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>