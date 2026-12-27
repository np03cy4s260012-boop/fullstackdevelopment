
<?php
require __DIR__ . '/connect.php';
require 'session_config.php';


// Search, filter and pagination settings
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = ($page !== false && $page > 0) ? $page : 1;

$perPage = 10;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

// Allowed resource types
$allowedTypes = ['PDF', 'Video', 'Article'];

if ($filter !== '' && in_array($filter, $allowedTypes, true)) {
    $where[] = 'ResourceType = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

// Count matching resources
$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Resources' . $whereSql
);

$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch resources
$sql = 'SELECT ResourceID, CourseID, Title, Description,
               ResourceType, ResourceURL, ResourceImage
        FROM Resources'
        . $whereSql .
        ' ORDER BY ResourceID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSpace - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container navbar">
        <h1 class="logo">EduSpace</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
            <a href="logout.php">Logout</a>

        </nav>
    </div>
</header>

<main>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container hero-content">

            <div class="hero-text">
                <h2>Welcome to EduSpace</h2>
                <h3>Learn Today, Build Your Future!</h3>

                <p>
                    EduSpace is a student learning platform where
                    students can explore courses, find study materials
                    and improve their knowledge.
                </p>

                <a href="#courses" class="btn">Explore Resources</a>
            </div>

            <figure class="hero-image">
                <img src="image/vs.webp"
                     alt="Student studying with learning materials">

                <figcaption>
                    Learning makes a brighter future.
                </figcaption>
            </figure>

        </div>
    </section>

    <!-- Statistics -->
    <section class="statistics">
        <div class="container stats-grid">

            <article>
                <h2><?= $totalRecords ?></h2>
                <p>Learning Resources</p>
            </article>

            <article>
                <h2>10+</h2>
                <p>Study Topics</p>
            </article>

            <article>
                <h2>100%</h2>
                <p>Learning Focused</p>
            </article>

        </div>
    </section>

    <!-- Main Layout -->
    <div class="container page-layout">

        <div class="main-content">

            <!-- Resources Section -->
            <section class="section" id="courses">

                <h2>Our Learning Resources</h2>

                <p class="section-description">
                    Explore different subjects and develop new skills.
                </p>

                <!-- Success message -->
                <?php if (isset($_GET['deleted'])): ?>
                    <p class="success-message">
                        Resource deleted successfully!
                    </p>
                <?php endif; ?>

                <!-- Search and Filter -->
                <form method="get" action="index.php" class="search-form">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search resources..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <select name="filter">

                        <option value="">All Resource Types</option>

                        <option value="PDF"
                            <?= $filter === 'PDF' ? 'selected' : '' ?>>
                            PDF
                        </option>

                        <option value="Video"
                            <?= $filter === 'Video' ? 'selected' : '' ?>>
                            Video
                        </option>

                        <option value="Article"
                            <?= $filter === 'Article' ? 'selected' : '' ?>>
                            Article
                        </option>

                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>

                </form>

                <!-- Add Resource Button -->
                <p>
                    <a href="add.php" class="btn">
                        Add New Resource
                    </a>
                </p>

                <div class="course-grid">

                    <?php if (empty($rows)): ?>

                        <p>No records found.</p>

                    <?php else: ?>

                        <?php foreach ($rows as $row): ?>

                            <article class="course-card">

                                <?php if (!empty($row['ResourceImage'])): ?>

                                    <img
                                        src="uploads/<?= rawurlencode($row['ResourceImage']) ?>"
                                        alt="<?= htmlspecialchars($row['Title'], ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                <?php endif; ?>

                                <div class="card-content">

                                    <h3>
                                        <?= htmlspecialchars($row['Title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($row['Description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p>
                                        Course ID:
                                        <?= (int) $row['CourseID'] ?>
                                    </p>

                                    <p>
                                        Resource Type:
                                        <?= htmlspecialchars($row['ResourceType'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <?php if (!empty($row['ResourceURL'])): ?>

                                        <a
                                            href="<?= htmlspecialchars($row['ResourceURL'], ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank"
                                            rel="noopener noreferrer">
                                            Open Resource
                                        </a>

                                    <?php endif; ?>

                                    <div class="resource-actions">

                                        <!-- Edit -->
                                        <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">
                                            Edit
                                        </a>

                                        |

                                        <!-- Delete: Opens confirmation page -->
                                        <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">
                                            Delete
                                        </a>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <?php
                            $linkParams = [
                                'page' => $i,
                                'q' => $search,
                                'filter' => $filter
                            ];

                            $url = 'index.php?' . http_build_query($linkParams);
                            ?>

                            <a
                                href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $page === $i ? 'aria-current="page"' : '' ?>
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                    </div>

                <?php endif; ?>

            </section>

            <!-- Multimedia -->
            <section class="section" id="media">

                <h2>Multimedia Learning</h2>

                <p class="section-description">
                    Learn through video and audio materials.
                </p>

                <div class="media-grid">

                    <article class="media-card">
                        <h3>Educational Video</h3>
                        <p>Watch a sample educational video.</p>

                        <video controls>
                            <source
                                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">
                            Your browser does not support video.
                        </video>
                    </article>

                    <article class="media-card">
                        <h3>Audio Learning</h3>
                        <p>Listen to an audio sample.</p>

                        <audio controls>
                            <source
                                src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>
                    </article>

                </div>

            </section>

            <!-- Study Tips -->
            <section class="section">

                <h2>Study Tips</h2>

                <div class="tips-list">

                    <article class="tip">
                        <h3>1. Make a Study Plan</h3>
                        <p>
                            Organise your time and complete tasks on schedule.
                        </p>
                    </article>

                    <article class="tip">
                        <h3>2. Practise Regularly</h3>
                        <p>
                            Practise what you learn to improve your skills.
                        </p>
                    </article>

                    <article class="tip">
                        <h3>3. Take Breaks</h3>
                        <p>
                            Take short breaks to stay focused and active.
                        </p>
                    </article>

                </div>

            </section>

        </div>

        <!-- Sidebar -->
        <aside class="sidebar" id="about">

            <section class="sidebar-card">

                <h2>About EduSpace</h2>

                <p>
                    EduSpace is a student learning platform designed
                    to provide easy access to educational resources,
                    courses and study materials.
                </p>

            </section>

            <!-- Announcements -->
            <section class="sidebar-card">

                <h2>Announcements</h2>

                <article class="announcement">
                    <h3>New Study Materials</h3>
                    <p>Explore new learning resources.</p>
                </article>

                <article class="announcement">
                    <h3>Study Reminder</h3>
                    <p>Remember to revise your lessons regularly.</p>
                </article>

            </section>

            <!-- Useful Links -->
            <section class="sidebar-card">

                <h2>Useful Links</h2>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/">MDN</a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/">Coursera</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/">Khan Academy</a>
                    </li>
                </ul>

            </section>

        </aside>

    </div>

</main>

<!-- Footer -->
<footer>

    <div class="container footer-content">

        <h2>EduSpace</h2>

        <p>Your space for learning and knowledge.</p>

        <p>&copy; 2026 EduSpace. All Rights Reserved.</p>

    </div>

</footer>

</body>
</html>
