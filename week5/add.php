
<?php
require 'auth_check.php';
require 'connect.php';


$errors = [];

$courseID = '';
$title = '';
$description = '';
$type = '';
$url = '';
$image = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseID = filter_var(
        $_POST['CourseID'] ?? '',
        FILTER_VALIDATE_INT
    );

    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $type = $_POST['ResourceType'] ?? '';
    $url = trim($_POST['ResourceURL'] ?? '');
    $image = trim($_POST['ResourceImage'] ?? '');

    if ($courseID === false || $courseID < 1) {
        $errors[] = 'Please enter a valid Course ID.';
    }

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    if (!in_array($type, ['PDF', 'Video', 'Article'], true)) {
        $errors[] = 'Please select a valid resource type.';
    }

    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO Resources
             (CourseID, Title, Description, ResourceType, ResourceURL, ResourceImage)
             VALUES
             (:courseID, :title, :description, :type, :url, :image)'
        );

        $stmt->execute([
            'courseID' => $courseID,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'url' => $url,
            'image' => $image
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container navbar">
        <h1 class="logo">EduSpace</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Resources</a>
        </nav>
    </div>
</header>

<main class="container">

    <section class="section">

        <h2>Add New Resource</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">

            <label for="CourseID">Course ID</label>
            <input type="number" id="CourseID" name="CourseID"
                   value="<?= htmlspecialchars((string) $courseID) ?>" required>
            <br><br>

            <label for="Title">Title</label>
            <input type="text" id="Title" name="Title"
                   value="<?= htmlspecialchars($title) ?>" required>
            <br><br>

            <label for="Description">Description</label>
            <textarea id="Description" name="Description"><?= htmlspecialchars($description) ?></textarea>
            <br><br>

            <label for="ResourceType">Resource Type</label>
            <select id="ResourceType" name="ResourceType" required>
                <option value="">Select Type</option>
                <option value="PDF" <?= $type === 'PDF' ? 'selected' : '' ?>>PDF</option>
                <option value="Video" <?= $type === 'Video' ? 'selected' : '' ?>>Video</option>
                <option value="Article" <?= $type === 'Article' ? 'selected' : '' ?>>Article</option>
            </select>
            <br><br>

            <label for="ResourceURL">Resource URL</label>
            <input type="url" id="ResourceURL" name="ResourceURL"
                   value="<?= htmlspecialchars($url) ?>">
            <br><br>

            <label for="ResourceImage">Resource Image</label>
            <input type="text" id="ResourceImage" name="ResourceImage"
                   value="<?= htmlspecialchars($image) ?>">
            <br><br>

            <button type="submit">Add Resource</button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

</body>
</html>
