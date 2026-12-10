<?php
$conn = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
$word = trim($_GET['word'] ?? '');

// Prepared statement protects against SQL injection
$stmt = $conn->prepare("SELECT synonym FROM words WHERE word = ?");
$stmt->bind_param("s", $word);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Synonym Dictionary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
    <?php if ($result->num_rows > 0): ?>
        <h1><?= htmlspecialchars($word) ?></h1>
        <?php while ($row = $result->fetch_assoc()): ?>
            <p><?= htmlspecialchars($row['synonym']) ?></p>
        <?php endwhile; ?>
    <?php else: ?>
        <h1>Not found</h1>
        <p>No synonym for this word yet. Try another one.</p>
    <?php endif; ?>
    <a href="index.html" class="back">Back</a>
</div>
</body>
</html>
