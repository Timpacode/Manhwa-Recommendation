<?php
session_start();
require_once 'db.php'; // Include your database connection

// Fetch manhwa data along with their genres from the database
$sql = "SELECT M.MANHWA_ID, M.TITLE, M.ManhwaImage, M.DESCRIPTION, G.GENRE_NAME 
        FROM TBLMANHWA M
        LEFT JOIN TBLGENRE G ON M.MANHWA_ID = G.MANHWA_ID";
$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

$manhwaList = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $manhwaList[] = $row; // Store each manhwa in an array
    }
} else {
    $manhwaList = []; // No manhwa found
}
$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manhwa Haven</title>
    <link rel="icon" href="sample/RealIcon.png" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="manhwalist.css">
    <link rel="stylesheet" href="Genre.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="manhwalist-buttons.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <div>
        <span class="logo">MANHWA<span class="highlight">HAVEN</span></span>
        <div class="underline"></div>
    </div>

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
    <div class="highlight">MANHWA LIST</div>
    <div class="underline"></div>

    <!-- Genre Filter Buttons -->
    <div class="genre-buttons">
        <button class="ViewButton" onclick="filterGenre('all')">All</button>
        <button class="ViewButton" onclick="filterGenre('Murim')">Murim</button>
        <button class="ViewButton" onclick="filterGenre('Isekai')">Isekai</button>
        <button class="ViewButton" onclick="filterGenre('Genius')">Genius</button>
        <button class="ViewButton" onclick="filterGenre('Non-Cliché')">Non-Cliché</button>
    </div>

    <!-- Search Box -->
    <div class="search-container" style="margin: 15px 0; max-width: 600px; margin-left: auto; margin-right: auto;">
        <input type="text" id="searchInput" placeholder="Search manhwa..." style="width: 100%; padding: 14px 25px; font-size: 20px;
         border-radius: 30px; border: 2px solid #6a1b9a; box-shadow: 0 4px 8px rgba(106, 27, 154, 0.2); transition: border-color 0.4s ease,
          box-shadow 0.4s ease; font-family: 'Montserrat', sans-serif; color: #4a148c;">
    </div>

    <!-- Manhwa List -->
    <div class="ManhwaLayout" id="manhwa-list">
    <?php if (!empty($manhwaList)): ?>
        <?php foreach ($manhwaList as $manhwa): ?>
            <div class="GenreItem" data-genre="<?php echo htmlspecialchars($manhwa['GENRE_NAME'] ?? 'Unknown'); ?>">
                <a href="post.php?manhwa_id=<?php echo $manhwa['MANHWA_ID']; ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                    <img src="<?php echo htmlspecialchars($manhwa['ManhwaImage']); ?>" alt="<?php echo htmlspecialchars($manhwa['TITLE']); ?>">
                    <div class="GenreContent">
                        <h2><?php echo htmlspecialchars($manhwa['TITLE']); ?></h2>
                        <p><?php echo htmlspecialchars($manhwa['DESCRIPTION']); ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No manhwa found.</p> <!-- Message if no manhwa is available -->
    <?php endif; ?>
    </div>

    <footer class="footer">
        &copy; 2025 Manhwa Haven. All rights reserved.
    </footer>

    <script>
        function filterGenre(genre) {
            const items = document.querySelectorAll('.GenreItem');
            const buttons = document.querySelectorAll('.genre-buttons .ViewButton');

            buttons.forEach(button => {
                button.classList.remove('active');
            });

            // Set active button
            const activeButton = Array.from(buttons).find(btn => {
                return btn.textContent.toLowerCase() === genre.toLowerCase();
            });
            if (activeButton) {
                activeButton.classList.add('active');
            }

            items.forEach(item => {
                if (genre === 'all') {
                    item.style.display = 'flex';
                } else {
                    let itemGenre = item.getAttribute('data-genre');
                    if (itemGenre) {
                        itemGenre = itemGenre.toLowerCase();
                    }
                    item.style.display = (itemGenre === genre.toLowerCase()) ? 'flex' : 'none';
                }
            });
        }

        // Initialize filter to show all on page load
        document.addEventListener('DOMContentLoaded', () => {
            filterGenre('all');

            // Add search input event listener
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', () => {
                const searchTerm = searchInput.value.toLowerCase();
                const items = document.querySelectorAll('.GenreItem');

                items.forEach(item => {
                    const title = item.querySelector('.GenreContent h2').textContent.toLowerCase();

                    if (title.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
