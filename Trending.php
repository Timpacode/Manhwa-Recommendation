<?php
session_start();
require_once 'db.php'; // Include your database connection

// Fetch top 10 highest-rated manhwa based on average ratings that have comments
$sql = "SELECT M.MANHWA_ID, M.TITLE, M.ManhwaImage, M.DESCRIPTION, G.GENRE_NAME, 
        COALESCE(AVG(R.RATING), 0) AS AVGRATING, COUNT(R.RATING_ID) AS COMMENT_COUNT
        FROM TBLMANHWA M
        LEFT JOIN TBLRATING R ON M.MANHWA_ID = R.MANHWA_ID AND R.comment_status = 'ACTIVE'
        LEFT JOIN TBLGENRE G ON M.MANHWA_ID = G.MANHWA_ID
        GROUP BY M.MANHWA_ID
        HAVING COMMENT_COUNT > 0  -- Only include manhwa with at least one comment
        ORDER BY AVGRATING DESC
        LIMIT 10";

$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

// Prepare an array to hold the trending manhwa
$trendingManhwa = [];

// Fetch the results and store them in the array
while ($row = $result->fetch_assoc()) {
    $trendingManhwa[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manhwa Haven</title>
    <link rel="icon" href="sample/RealIcon.png" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Genre.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Reco.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <!-- Logo -->
    <div>
        <span class="logo">MANHWA<span class="highlight">HAVEN</span></span>
        <div class="underline"></div>
    </div>

    <!-- Navigation -->
    <header class="header">
        <h4>
            <a href="Manhwalist.php">MANHWA LIST</a>
            <a href="Trending.php">TRENDING</a>
            <a href="sample.php">HOME</a>
            <a href="ContactUs.php">CONTACT US</a>
            <a href="editprofile.php">PROFILE</a>
        </h4>
    </header>
    <div class="underline"></div>
    
    <!-- Page Title -->
    <div class="highlight">TRENDING</div>
    <div class="underline"></div>
    
    <!-- Intro Text -->
    <div class="TopInfo">
        <h1>Explore the Hottest Korean Manhwa of 2025</h1>
        <p>
            Discover the Latest Manhwa that are newly released which we carefully selected<br>
            that matched our criteria. Our criteria need the manhwa to have unique plot and <br>
            beautiful drawing that will keep our readers hooked.
        </p>
    </div>

    <!-- Trending Manhwa Entries -->
    <div class="ManhwaLayout" id="manhwa-list">
        <?php if (!empty($trendingManhwa)): ?>
            <?php foreach ($trendingManhwa as $row): ?>
                <div class="GenreItem" data-genre="<?php echo htmlspecialchars($row['GENRE_NAME'] ?? 'Unknown'); ?>">
                    <a href="post.php?manhwa_id=<?php echo $row['MANHWA_ID']; ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                        <img src="<?php echo htmlspecialchars($row['ManhwaImage']); ?>" alt="<?php echo htmlspecialchars($row['TITLE']); ?>">
                        <div class="GenreContent">
                            <h2><?php echo htmlspecialchars($row['TITLE']); ?></h2>
                            <p>Genre: <?php echo htmlspecialchars($row['GENRE_NAME']); ?></p>
                            <p>Average Rating: <?php echo number_format($row['AVGRATING'], 2); ?> / 5</p>
                            <p><?php echo htmlspecialchars($row['DESCRIPTION']); ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No trending manhwa found.</p> <!-- Message if no manhwa is available -->
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; 2025 Manhwa Haven. All rights reserved.
    </footer>

</body>
</html>