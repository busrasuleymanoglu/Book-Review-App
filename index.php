<?php
session_start();
include("includes/db_connect.php");

// Get all books for the scrolling sections
$all_books = $conn->query("SELECT book_id, title, cover_url FROM books LIMIT 20");
$books = mysqli_fetch_all($all_books, MYSQLI_ASSOC);

// Split into two rows
$row1_books = array_slice($books, 0, ceil(count($books) / 2));
$row2_books = array_slice($books, ceil(count($books) / 2));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookReviewTracker - Your Personal Reading Journey</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #E9EAEC;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* Header */
        .app-header {
            background: #EFE7DC;
            padding: 18px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #E0D6C8;
            flex-wrap: wrap;
            gap: 15px;
            position: relative;
            z-index: 10;
        }

        .logo {
            font-size: 20px;
            font-weight: 600;
            color: #B08968;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: #5C4A3A;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #B08968;
        }

        /* Hero Section with Background */
        .hero {
            position: relative;
            background: linear-gradient(135deg, #2C3E2F 0%, #1a2a1c 100%);
            padding: 80px 20px 100px 20px;
            text-align: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1600&h=400&fit=crop');
            background-size: cover;
            background-position: center;
            opacity: 0.15;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            color: white;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .hero p {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 32px;
        }

        .explore-btn {
            display: inline-block;
            background: #B08968;
            color: white;
            padding: 14px 36px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .explore-btn:hover {
            background: #9a7856;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        /* Scrolling Books Section */
        .scrolling-section {
            background: #F5EFE7;
            padding: 40px 0;
            overflow: hidden;
        }

        .scroll-container {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            padding: 20px 0;
        }

        .scroll-track {
            display: inline-block;
            white-space: nowrap;
            animation: scroll 30s linear infinite;
        }

        .scroll-track:hover {
            animation-play-state: paused;
        }

        .scroll-track img {
            width: 140px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin: 0 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s;
            cursor: pointer;
        }

        .scroll-track img:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 28px rgba(0,0,0,0.25);
        }

        /* Reverse direction for second row */
        .scroll-track-reverse {
            display: inline-block;
            white-space: nowrap;
            animation: scrollReverse 35s linear infinite;
        }

        .scroll-track-reverse:hover {
            animation-play-state: paused;
        }

        .scroll-track-reverse img {
            width: 140px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin: 0 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s;
            cursor: pointer;
        }

        .scroll-track-reverse img:hover {
            transform: scale(1.05);
        }

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes scrollReverse {
            0% {
                transform: translateX(-50%);
            }
            100% {
                transform: translateX(0);
            }
        }

        /* Footer */
        .app-footer {
            text-align: center;
            padding: 24px;
            font-size: 12px;
            color: #A0A0A0;
            background: #EFE7DC;
            border-top: 1px solid #E0D6C8;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 14px; }
            .scroll-track img, .scroll-track-reverse img { width: 100px; height: 142px; margin: 0 6px; }
            .app-header { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
        }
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

<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1>Welcome to BookReviewTracker</h1>
        <p>Discover your next favorite book. Track your reading journey.</p>
        <a href="books.php" class="explore-btn">Explore Our Catalogue →</a>
    </div>
</div>

<!-- Scrolling Books Row 1 -->
<div class="scrolling-section">
    <div class="scroll-container">
        <div class="scroll-track">
            <?php foreach($row1_books as $book): ?>
                <img src="<?php echo $book['cover_url'] ?: 'https://picsum.photos/id/101/140/200'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
            <?php endforeach; ?>
            <!-- Duplicate for seamless scrolling -->
            <?php foreach($row1_books as $book): ?>
                <img src="<?php echo $book['cover_url'] ?: 'https://picsum.photos/id/101/140/200'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Scrolling Books Row 2 (Reverse Direction) -->
<div class="scrolling-section" style="padding-top: 0;">
    <div class="scroll-container">
        <div class="scroll-track-reverse">
            <?php foreach($row2_books as $book): ?>
                <img src="<?php echo $book['cover_url'] ?: 'https://picsum.photos/id/102/140/200'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
            <?php endforeach; ?>
            <!-- Duplicate for seamless scrolling -->
            <?php foreach($row2_books as $book): ?>
                <img src="<?php echo $book['cover_url'] ?: 'https://picsum.photos/id/102/140/200'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="app-footer">
    © 2026 BookReviewTracker — Your personal reading journey
</div>

</body>
</html>
