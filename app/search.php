<?php
$conn = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
$word = trim($_GET['word'] ?? '');

// Prepared statement protects against SQL injection
$stmt = $conn->prepare("SELECT synonym FROM words WHERE word = ?");
$stmt->bind_param("s", $word);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No synonym found for " . htmlspecialchars($word) . "</p>";
} else {
    echo "<h2>Synonyms of " . htmlspecialchars($word) . "</h2><ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['synonym']) . "</li>";
    }
    echo "</ul>";
}

echo '<a href="index.html">Back</a>';
