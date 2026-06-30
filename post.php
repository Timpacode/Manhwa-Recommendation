<?php
session_start();
require_once 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo "User  not logged in.";
    exit();
}

$user_id = $_SESSION['userid'];

// Determine if the user is admin
$is_admin = false;
$sql = "SELECT usertype FROM TBLPERSON WHERE USER_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    if ($row['usertype'] === 'admin') {
        $is_admin = true;
    }
}
$stmt->close();

// Get the manhwa ID from the URL, default to 1 if not set
$manhwa_id = isset($_GET['manhwa_id']) ? intval($_GET['manhwa_id']) : 1;

// Handle deletion of a comment by admin
if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_comment'])) {
    $delete_comment_id = intval($_POST['delete_comment_id']);

    // Update comment_status to 'Deleted' for given comment id
    $sql = "UPDATE TBLRATING SET comment_status = 'Deleted' WHERE RATING_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_comment_id);
    if ($stmt->execute()) {
        // Optionally, you can add a success message here
    } else {
        // Optionally, you can add an error message here
    }
    $stmt->close();

    // Redirect to same page to reflect changes and avoid resubmission
    header("Location: post.php?manhwa_id=" . $manhwa_id);
    exit();
}

// Fetch manhwa details
$sql = "SELECT * FROM TBLMANHWA WHERE MANHWA_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $manhwa_id);
$stmt->execute();
$manhwa_result = $stmt->get_result();

if ($manhwa_result->num_rows > 0) {
    $manhwa = $manhwa_result->fetch_assoc();
} else {
    echo "Manhwa not found.";
    exit();
}
$stmt->close();

// Fetch active ratings and comments (exclude deleted)
$sql = "SELECT TBLRATING.RATING, TBLRATING.COMMENTS, TBLPERSON.Uname, TBLPERSON.avatar, TBLRATING.TIMESTAMPS, TBLRATING.RATING_ID AS rating_id 
        FROM TBLRATING
        JOIN TBLPERSON ON TBLRATING.USER_ID = TBLPERSON.USER_ID
        WHERE TBLRATING.MANHWA_ID = ? AND TBLRATING.comment_status = 'ACTIVE'
        ORDER BY TBLRATING.TIMESTAMPS DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $manhwa_id);
$stmt->execute();
$rating_result = $stmt->get_result();
$stmt->close();

// Initialize error message variable
$error_message = '';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['userid'];

    // Validate input
    if (empty($rating) || empty($comment)) {
        $error_message = "Please provide both a rating and a comment.";
    } else {
        // Insert the review into the database
        $sql = "INSERT INTO TBLRATING (USER_ID, MANHWA_ID, RATING, COMMENTS) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiis", $user_id, $manhwa_id, $rating, $comment);
        $stmt->execute();
        $stmt->close();

        // Redirect to the same post page to show the updated comments
        header("Location: post.php?manhwa_id=" . $manhwa_id);
        exit();
    }
}

// Determine the image source
$imagePath1 = __DIR__ . '/uploads/' . $manhwa['ManhwaImage'];
$imagePath2 = __DIR__ . '/' . $manhwa['ManhwaImage'];
$imageSrc = '';

if (file_exists($imagePath1)) {
    $imageSrc = 'uploads/' . $manhwa['ManhwaImage'];
} elseif (file_exists($imagePath2)) {
    $imageSrc = $manhwa['ManhwaImage'];
} else {
    $imageSrc = 'uploads/placeholder.jpg'; // Default image if none exists
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo htmlspecialchars($manhwa['TITLE']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="manhwa-detail.css">
    <style>
        body {
            background-color: #1e1e1e;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .manhwa-detail {
            max-width: 1200px;
            margin: 40px auto;
            background-color: #2b2b2b;
            border-radius: 12px;
            padding: 20px;
            box-sizing: border-box;
        }
        .manhwa-header {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: flex-start;
        }
        .manhwa-image {
            max-width: 200px;
            max-height: 350px;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
        }
        .manhwa-image img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 10px;
            object-fit: contain;
        }
        .manhwa-info {
            flex: 1 1 0;
            min-width: 300px;
        }
        .manhwa-info h1 {
            margin-top: 0;
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #ffcc00;
        }
        .manhwa-info p.description {
            font-size: 1.1rem;
            line-height: 1.4;
            white-space: pre-wrap;
        }
        .ratings {
            margin-top: 20px;
            font-size: 1.3rem;
            font-weight: bold;
            color: #ffa500;
        }
        .comments-section {
            margin-top: 40px;
            max-height: 400px;
            overflow-y: auto;
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 15px 20px;
        }
        .comment-box {
            border-bottom: 1px solid #555;
            padding: 12px 0;
            word-wrap: break-word;
            position: relative;
        }
        .comment-box:last-child {
            border-bottom: none;
        }
        .comment-header {
            position: relative; /* CONTAIN delete button absolutely */
            display: flex;
            align-items: center;
            padding-right: 70px; /* space for delete button */
            font-weight: 600;
            font-size: 1.1rem;
            color: #ffb347;
            padding-left: 10px;
            padding-right: 10px;
        }
        .comment-header > .left {
            flex-grow: 1;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .comment-timestamp {
            font-size: 0.9rem;
            color: #bbb;
            font-style: italic;
            margin-top: 3px;
            padding-left: 10px;
            padding-right: 10px;
        }
        .comment-box p {
            margin-top: 8px;
            font-size: 1rem;
            white-space: pre-wrap;
            color: #ddd;
            padding-left: 10px;
            padding-right: 10px;
        }
        .delete-comment-form {
            position: absolute;
            right: 0; 
            top: 50%;
            transform: translateY(-50%);
            margin: 0;
        }
        .delete-comment-form button {
            background-color: #d9534f;
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            padding: 4px 8px;
            font-size: 0.9rem;
            transition: background-color 0.25s ease;
        }
        .delete-comment-form button:hover {
            background-color: #c9302c;
        }
        .review-form {
            margin-top: 40px;
            background-color: #333;
            padding: 25px;
            border-radius: 12px;
        }
        .review-form h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #ffcc00;
        }
        .review-form .star-rating {
            font-size: 40px;
            color: #ccc;
            margin-bottom: 15px;
        }
        .star {
            cursor: pointer;
            user-select: none;
            transition: color 0.3s ease;
        }
        .star:hover,
        .star.selected {
            color: #ffcc00;
        }
        .review-form textarea {
            width: 100%;
            border-radius: 8px;
            border: 1px solid #555;
            padding: 12px;
            font-size: 16px;
            resize: vertical;
            color: #222;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            color: #fff;
        }
        .review-form button {
            margin-top: 15px;
            background-color: #ffcc00;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: bold;
            cursor: pointer;
            color: #333;
            transition: background-color 0.25s ease;
            font-size: 18px;
        }
        .review-form button:hover {
            background-color: #ffb700;
        }
        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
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
<div class="highlight">MANHWA DETAILS</div>
<div class="underline"></div>

<div class="manhwa-detail">
    <div class="manhwa-header">
        <div class="manhwa-image">
            <img src="<?php echo htmlspecialchars($imageSrc); ?>" alt="Manhwa Image">
        </div>
        <div class="manhwa-info">
            <h1><?php echo htmlspecialchars($manhwa['TITLE']); ?></h1>
            <p class="description"><?php echo nl2br(htmlspecialchars($manhwa['DESCRIPTION'])); ?></p>
            <div class="ratings">
                <strong>Rating: </strong>
                <?php
                $stmtAvg = $conn->prepare("SELECT RATING FROM TBLRATING WHERE MANHWA_ID = ? AND comment_status = 'ACTIVE'");
                $stmtAvg->bind_param("i", $manhwa_id);
                $stmtAvg->execute();
                $rateResult = $stmtAvg->get_result();

                $total_rating = 0;
                $count = 0;
                while ($row = $rateResult->fetch_assoc()) {
                    $total_rating += $row['RATING'];
                    $count++;
                }

                $average_rating = ($count > 0) ? $total_rating / $count : 0;
                echo number_format($average_rating, 1) . ' / 5';
                ?>
            </div>
        </div>
    </div>

    <div class="comments-section" tabindex="0">
        <h3>Ratings and Comments</h3>
        <?php if ($rating_result->num_rows === 0) : ?>
            <p>No reviews yet. Be the first to leave a review!</p>
        <?php else : ?>
            <?php while ($rating = $rating_result->fetch_assoc()) : ?>
                <div class="comment-box" id="comment-<?php echo $rating['rating_id']; ?>">
                    <div class="comment-header">
                        <div class="left">
                            <img src="<?php echo htmlspecialchars($rating['avatar'] ?? 'default_avatar.png'); ?>" alt="User  Avatar" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;">
                            <span><?php echo htmlspecialchars($rating['Uname']); ?></span>
                            <span><?php echo $rating['RATING']; ?> stars</span>
                        </div>
                        <?php if ($is_admin) : ?>
                        <form class="delete-comment-form" method="POST">
                            <input type="hidden" name="delete_comment_id" value="<?php echo $rating['rating_id']; ?>">
                            <button type="submit" name="delete_comment" title="Delete Comment">Delete</button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <div class="comment-timestamp">
                        <?php
                        $date = new DateTime($rating['TIMESTAMPS']);
                        echo $date->format('F j, Y, g:i a');
                        ?>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($rating['COMMENTS'])); ?></p>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div class="review-form">
        <h3>Leave a Review</h3>
        <div class="star-rating">
            <span onclick="gfg(1)" class="star">★</span>
            <span onclick="gfg(2)" class="star">★</span>
            <span onclick="gfg(3)" class="star">★</span>
            <span onclick="gfg(4)" class="star">★</span>
            <span onclick="gfg(5)" class="star">★</span>
        </div>
        <h3 id="output">Rating is: 0/5</h3>
        <form action="post.php?manhwa_id=<?php echo $manhwa_id; ?>" method="POST">
            <input type="hidden" name="rating" id="rating" value="0" required>
            <label for="comment">Comment:</label><br>
            <textarea name="comment" id="comment" rows="4" required></textarea><br>
            <button type="submit" name="submit_review">Submit Review</button>
        </form>
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
    </div>
</div>

<script>
    let stars = document.getElementsByClassName("star");
    let output = document.getElementById("output");

    function gfg(n) {
        remove();
        for(let i=0; i<n; i++) {
            stars[i].classList.add("selected");
        }
        output.innerText = "Rating is: " + n + "/5";
        document.getElementById("rating").value = n;
    }

    function remove() {
        for(let i=0; i<stars.length; i++) {
            stars[i].classList.remove("selected");
        }
    }

    for (let i=0; i<stars.length; i++) {
        stars[i].addEventListener("mouseover", () => {
            remove();
            for (let j=0; j<=i; j++) {
                stars[j].classList.add("selected");
            }
        });
        stars[i].addEventListener("mouseout", () => {
            remove();
            let currentRating = document.getElementById("rating").value;
            for (let j=0; j<currentRating; j++) {
                stars[j].classList.add("selected");
            }
        });
    }
</script>
</body>
</html>

<?php
$conn->close();
?>