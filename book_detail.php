<?php
session_start();
include("includes/db_connect.php");

$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Add Review
if (isset($_POST['add_review'])) {
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);
    $user_id = $_SESSION['user_id'];
    $conn->query("INSERT INTO reviews (rating, comment, user_id, book_id) VALUES ($rating, '$comment', $user_id, $book_id)");
    $review_msg = "Review added!";
}

// Add to Library
if (isset($_POST['add_to_library'])) {
    $user_id = $_SESSION['user_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $check = $conn->query("SELECT * FROM user_books WHERE user_id = $user_id AND book_id = $book_id");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE user_books SET status = '$status' WHERE user_id = $user_id AND book_id = $book_id");
        $library_msg = "Book status updated!";
    } else {
        $conn->query("INSERT INTO user_books (user_id, book_id, status) VALUES ($user_id, $book_id, '$status')");
        $library_msg = "Book added to your library!";
    }
}

$book_result = $conn->query("SELECT * FROM books WHERE book_id = $book_id");
$book = $book_result->fetch_assoc();
$reviews = $conn->query("SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE book_id = $book_id ORDER BY reviews.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($book['title']); ?> - BookReviewTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #E9EAEC; font-family: 'Inter', sans-serif; }
        .app-header { background: #EFE7DC; padding: 18px 36px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E0D6C8; flex-wrap: wrap; gap: 15px; }
        .logo { font-size: 20px; font-weight: 600; color: #B08968; }
        .nav-links { display: flex; gap: 28px; flex-wrap: wrap; }
        .nav-links a { font-size: 14px; font-weight: 500; color: #5C4A3A; text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: #B08968; }
        .container { width: 900px; margin: 45px auto; background: #F5EFE7; padding: 32px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .success { background: #e8f5e8; color: #4a7c4e; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .book-detail { display: flex; gap: 30px; flex-wrap: wrap; margin-bottom: 30px; }
        .book-cover-large { width: 200px; height: 280px; background-size: cover; background-position: center; border-radius: 8px; box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
        .book-info { flex: 1; }
        h1 { font-size: 28px; font-weight: 600; color: #2F2F2F; margin-bottom: 8px; }
        .author { color: #7A7A7A; margin-bottom: 16px; }
        .section { margin-top: 30px; padding-top: 20px; border-top: 1px solid #E0D6C8; }
        h2 { font-size: 18px; font-weight: 600; color: #2F2F2F; margin-bottom: 15px; }
        .review-card { background: white; padding: 15px; border-radius: 8px; margin-bottom: 12px; }
        .review-name { font-weight: 600; color: #B08968; }
        select, textarea { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #E0D6C8; border-radius: 8px; font-family: 'Inter', sans-serif; }
        button { background: #B08968; color: white; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer; }
        button:hover { background: #9a7856; }
        .app-footer { text-align: center; padding: 20px; font-size: 12px; color: #A0A0A0; background: #EFE7DC; border-top: 1px solid #E0D6C8; margin-top: 30px; }
        @media (max-width: 768px) { .container { width: 95%; } .book-detail { flex-direction: column; align-items: center; text-align: center; } }
    </style>
</head>
<body>

<div class="app-header">
    <div class="logo">BookReviewTracker</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="books.php">Browse Books</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="my_library.php">My Library</a>
            
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php if(isset($library_msg)): ?>
        <div class="success"><?php echo $library_msg; ?></div>
    <?php endif; ?>
    
    <?php if(isset($review_msg)): ?>
        <div class="success"><?php echo $review_msg; ?></div>
    <?php endif; ?>

    <div class="book-detail">
        <div class="book-cover-large" style="background-image: url('<?php echo $book['cover_url']; ?>');"></div>
        <div class="book-info">
            <h1><?php echo htmlspecialchars($book['title']); ?></h1>
            <div class="author">by <?php echo htmlspecialchars($book['author']); ?></div>
            <div><strong>Genre:</strong> <?php echo htmlspecialchars($book['genre']); ?></div>
            <div><strong>Year:</strong> <?php echo $book['year']; ?></div>
        </div>
    </div>

    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="section">
        <h2>Add to My Library</h2>
        <form method="POST">
            <select name="status">
                <option value="currently_reading">Currently Reading</option>
                <option value="want_to_read">Next Up</option>
                <option value="completed">Finished</option>
            </select>
            <button type="submit" name="add_to_library">Add to Library</button>
        </form>
    </div>

    <div class="section">
        <h2>Write a Review</h2>
        <form method="POST">
            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">5 stars - Excellent</option>
                <option value="4">4 stars - Good</option>
                <option value="3">3 stars - Average</option>
                <option value="2">2 stars - Fair</option>
                <option value="1">1 star - Poor</option>
            </select>
            <textarea name="comment" rows="4" placeholder="Share your thoughts..." required></textarea>
            <button type="submit" name="add_review">Submit Review</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="section">
        <h2>Reviews</h2>
        <?php if($reviews->num_rows > 0): ?>
            <?php while($review = $reviews->fetch_assoc()): ?>
                <div class="review-card">
                    <div class="review-name"><?php echo htmlspecialchars($review['name']); ?></div>
                    <div>Rating: <?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?></div>
                    <p><?php echo htmlspecialchars($review['comment']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reviews yet. Be the first to review!</p>
        <?php endif; ?>
    </div>
</div>

<div class="app-footer">© 2026 BookReviewTracker — Your personal reading journey</div>

</body>
</html>
