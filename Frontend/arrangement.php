<?php
require __DIR__ . '/supabase_connect.php';

// Hent arrangementer + trenernavn
$sql = "SELECT a.*, t.navn AS trener_navn 
        FROM arrangement a 
        LEFT JOIN trenere t ON a.trener_id = t.trener_id 
        ORDER BY dato DESC, tid DESC";
$stmt = $pdo->query($sql);
$arrangementer = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Arrangementer - Ringerike FIK</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
        }

        .arrangement-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .arrangement-kort {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .arrangement-kort h2 {
            margin-top: 0;
            color: #2c3e50;
        }

        .arrangement-kort .felt {
            margin-bottom: 8px;
        }

        .arrangement-kort .label {
            font-weight: bold;
            color: #555;
        }

        @media (max-width: 600px) {
            .arrangement-kort {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kommende arrangementer</h1>
        <div class="arrangement-grid">
            <?php foreach ($arrangementer as $arr): ?>
                <div class="arrangement-kort">
                    <h2><?= htmlspecialchars($arr['type']) ?></h2>
                    <div class="felt"><span class="label">Arrangementnavn:</span> <?= htmlspecialchars($arr['navn']) ?></div>
                    <div class="felt"><span class="label">Dato:</span> <?= date('d.m.Y', strtotime($arr['dato'])) ?></div>
                    <div class="felt"><span class="label">Tid:</span> <?= $arr['tid'] ? date('H:i', strtotime($arr['tid'])) : 'Ikke angitt' ?></div>
                    <div class="felt"><span class="label">Sted:</span> <?= htmlspecialchars($arr['sted']) ?></div>
                    <div class="felt"><span class="label">Trener:</span> <?= htmlspecialchars($arr['trener_navn'] ?? 'Ikke angitt') ?></div>
                    <div class="felt"><span class="label">Beskrivelse:</span><br> <?= nl2br(htmlspecialchars($arr['beskrivelse'])) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
