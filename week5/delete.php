

<?php
require 'auth_check.php';
require 'connect.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

// Find the resource
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceImage
     FROM Resources
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit('Resource not found.');
}

// Delete only after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'DELETE FROM Resources WHERE ResourceID = :id'
    );

    $stmt->execute(['id' => $id]);

    // Remove uploaded image if one exists
    if (!empty($resource['ResourceImage'])) {
        $imagePath = __DIR__ . '/uploads/' .
                     basename($resource['ResourceImage']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    header('Location: index.php?deleted=1');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Resource</title>
</head>
<body>

    <h2>Delete Resource</h2>

    <p>
        Are you sure you want to delete:
        <strong>
            <?= htmlspecialchars($resource['Title']) ?>
        </strong>?
    </p>

    <form method="POST">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>

</body>
</html>
