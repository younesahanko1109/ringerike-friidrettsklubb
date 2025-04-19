
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Nyhet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h2>Legg til Nyhet</h2>
    <form action="process_nyheter.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">

        <div class="mb-3">
            <label for="tittel" class="form-label">Tittel:</label>
            <input type="text" name="tittel" id="tittel" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="innhold" class="form-label">Innhold:</label>
            <textarea name="innhold" id="innhold" rows="6" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="bilde" class="form-label">Velg bilde:</label>
            <input type="file" name="bilde" accept="image/*" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Publiser Nyhet</button>
        <a href="manage_nyheter.php" class="btn btn-secondary">Administrer Nyheter</a>
    </form>
</div>
</body>
</html>
