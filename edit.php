

<?php
require 'auth_check.php';
require 'connect.php';



$errors = [];

$id = filter_var($_GET['id'] ?? $_POST['ResourceID'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid Resource ID.');
}

// Fetch existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit('Resource not found.');
}

// Existing values
$courseID = $resource['CourseID'];
$title = $resource['Title'];
$description = $resource['Description'];
$type = $resource['ResourceType'];
$url = $resource['ResourceURL'];
$image = $resource['ResourceImage'];

// Update resource
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseID = filter_var($_POST['CourseID'] ?? '', FILTER_VALIDATE_INT);
    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $type = trim($_POST['ResourceType'] ?? '');
    $url = trim($_POST['ResourceURL'] ?? '');
    $image = trim($_POST['ResourceImage'] ?? '');

    if (!$courseID) {
        $errors[] = 'Please enter a valid Course ID.';
    }

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    $allowedTypes = ['PDF', 'Video', 'Article'];

    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = 'Please select a valid resource type.';
    }

    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Resources
             SET CourseID = :courseID,
                 Title = :title,
                 Description = :description,
                 ResourceType = :type,
                 ResourceURL = :url,
                 ResourceImage = :image
             WHERE ResourceID = :id'
        );

        $stmt->execute([
            'courseID' => $courseID,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'url' => $url ?: null,
            'image' => $image ?: null,
            'id' => $id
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

    <title>Edit Resource - EduSpace</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container navbar">
        <h1 class="logo">EduSpace</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Resources</a>
            <a href="index.php#media">Media</a>
            <a href="index.php#about">About</a>
        </nav>
    </div>
</header>

<main>

    <section class="section">
        <div class="container">

            <h2>Edit Learning Resource</h2>

            <p class="section-description">
                Update your learning resource details below.
            </p>

            <?php foreach ($errors as $error): ?>
                <p style="color:red;">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endforeach; ?>

            <form method="POST" action="edit.php?id=<?= (int)$id ?>">

                <input type="hidden" name="ResourceID"
                       value="<?= (int)$id ?>">

                <p>
                    <label for="CourseID">Course ID:</label><br>
                    <input type="number" id="CourseID" name="CourseID"
                           value="<?= htmlspecialchars((string)$courseID) ?>"
                           required>
                </p>

                <p>
                    <label for="Title">Title:</label><br>
                    <input type="text" id="Title" name="Title"
                           value="<?= htmlspecialchars($title) ?>"
                           maxlength="150" required>
                </p>

                <p>
                    <label for="Description">Description:</label><br>
                    <textarea id="Description" name="Description"
                              rows="5"><?= htmlspecialchars($description ?? '') ?></textarea>
                </p>

                <p>
                    <label for="ResourceType">Resource Type:</label><br>
                    <select id="ResourceType" name="ResourceType" required>

                        <option value="PDF" <?= $type === 'PDF' ? 'selected' : '' ?>>
                            PDF
                        </option>

                        <option value="Video" <?= $type === 'Video' ? 'selected' : '' ?>>
                            Video
                        </option>

                        <option value="Article" <?= $type === 'Article' ? 'selected' : '' ?>>
                            Article
                        </option>

                    </select>
                </p>

                <p>
                    <label for="ResourceURL">Resource URL:</label><br>
                    <input type="url" id="ResourceURL" name="ResourceURL"
                           value="<?= htmlspecialchars($url ?? '') ?>">
                </p>

                <p>
                    <label for="ResourceImage">Resource Image:</label><br>
                    <input type="text" id="ResourceImage" name="ResourceImage"
                           value="<?= htmlspecialchars($image ?? '') ?>">
                </p>

                <button type="submit" class="btn">
                    Save Changes
                </button>

                <a href="index.php" class="btn">
                    Cancel
                </a>

            </form>

        </div>
    </section>

</main>

<footer>
    <div class="container footer-content">
        <h2>EduSpace</h2>
        <p>Your space for learning and knowledge.</p>
        <p>&copy; 2026 EduSpace. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
