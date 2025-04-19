
<?php
require __DIR__ . '/supabase_connect.php';
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Våre Trenere</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        .trenere-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .trener-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .trener-card img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
        }
        .trener-card h4 {
            margin-top: 10px;
            color: #333;
        }
        .trener-card p {
            margin: 5px 0;
            color: #555;
        }
    </style>
</head>
<body>
    <h2>Våre Trenere</h2>
    <div class="trenere-container">
        <?php
        $stmt = $pdo->query("SELECT navn, epost, telefon, spesialitet, erfaring, bildet_trener FROM Trenere");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="trener-card">
            <?php if (!empty($row['bildet_trener'])): ?>
                <img src="<?= htmlspecialchars($row['bildet_trener']) ?>" alt="Bilde av trener">
            <?php endif; ?>
            <h4><?= htmlspecialchars($row['navn']) ?></h4>
            <p><strong>E-post:</strong> <?= htmlspecialchars($row['epost']) ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($row['telefon']) ?></p>
            <p><strong>Spesialitet:</strong> <?= htmlspecialchars($row['spesialitet']) ?></p>
            <p><strong>Erfaring:</strong> <?= htmlspecialchars($row['erfaring']) ?></p>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
