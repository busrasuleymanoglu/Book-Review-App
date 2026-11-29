<?php
session_start();
include("includes/db_connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT ub.*, b.title, b.author, b.cover_url
        FROM user_books ub 
        JOIN books b ON ub.book_id = b.book_id 
        WHERE ub.user_id = $user_id";
$result = $conn->query($sql);
$user_books = mysqli_fetch_all($result, MYSQLI_ASSOC);

$currently_reading = [];
$next_up = [];
$finished = [];

foreach ($user_books as $book) {
    switch ($book['status']) {
        case 'currently_reading':
            $currently_reading[] = $book;
            break;
        case 'want_to_read':
            $next_up[] = $book;
            break;
        case 'completed':
            $finished[] = $book;
            break;
    }
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Library - BookReviewTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
        background: #E9EAEC; 
        font-family: 'Inter', sans-serif; 
    }
    
    .app-header { 
        background: #EFE7DC; 
        padding: 18px 36px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        border-bottom: 1px solid #E0D6C8; 
        flex-wrap: wrap; 
        gap: 15px; 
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
    }
    
    .container { 
        max-width: 1200px; 
        width: 90%; 
        margin: 45px auto; 
        background: #F5EFE7; 
        padding: 32px; 
        border-radius: 20px; 
    }
    
    h1 { 
        font-size: 28px; 
        font-weight: 600; 
        color: #2F2F2F; 
        margin-bottom: 30px; 
    }
    
    .section { 
        margin-bottom: 55px; 
    }
    
    .section-title { 
        font-size: 18px; 
        font-weight: 600; 
        color: #5C4A3A; 
        margin-bottom: 20px;
        padding-bottom: 8px;
        border-bottom: 2px solid #B08968;
        display: inline-block;
    }
    
    .books-row { 
        display: flex; 
        gap: 28px; 
        flex-wrap: wrap; 
        align-items: flex-end; 
    }
    
    .book { 
        width: 110px; 
        cursor: pointer; 
        transition: transform 0.2s; 
    }
    
    .book:hover { 
        transform: translateY(-6px); 
    }
    
    .book-cover { 
        width: 110px; 
        height: 156px; 
        border-radius: 4px; 
        background-size: cover; 
        background-position: center; 
        box-shadow: 0 8px 16px rgba(0,0,0,0.2); 
    }
    
    .shelf { 
        background: linear-gradient(to bottom, #D4C4B0, #C8B89A, #B8A888); 
        height: 20px; 
        border-radius: 8px; 
        box-shadow: 0 6px 12px rgba(0,0,0,0.1); 
        width: 100%; 
        margin-top: 12px; 
    }
    
    .empty-shelf { 
        text-align: center; 
        padding: 40px; 
        color: #A0A0A0; 
        font-style: italic; 
        width: 100%; 
    }
    
    .app-footer { 
        text-align: center; 
        padding: 20px; 
        font-size: 12px; 
        color: #A0A0A0; 
        background: #EFE7DC; 
        border-top: 1px solid #E0D6C8; 
    }
    
    /* TABLET (768px and below) */
    @media (max-width: 768px) {
        .app-header {
            flex-direction: column;
            text-align: center;
            padding: 15px 20px;
        }
        
        .nav-links {
            justify-content: center;
            gap: 20px;
        }
        
        .container {
            width: 95%;
            padding: 20px;
            margin: 25px auto;
        }
        
        h1 {
            font-size: 24px;
            text-align: center;
        }
        
        .section-title {
            font-size: 16px;
        }
        
        .book {
            width: 90px;
        }
        
        .book-cover {
            width: 90px;
            height: 128px;
        }
        
        .books-row {
            gap: 20px;
            justify-content: center;
        }
    }
    
    /* MOBILE (480px and below) */
    @media (max-width: 480px) {
        .logo {
            font-size: 18px;
        }
        
        .nav-links a {
            font-size: 12px;
        }
        
        .container {
            padding: 15px;
        }
        
        h1 {
            font-size: 20px;
        }
        
        .section-title {
            font-size: 14px;
        }
        
        .book {
            width: 75px;
        }
        
        .book-cover {
            width: 75px;
            height: 107px;
        }
        
        .books-row {
            gap: 12px;
            justify-content: center;
        }
        
        .shelf {
            height: 16px;
            margin-top: 8px;
        }
        
        .app-footer {
            font-size: 10px;
            padding: 15px;
        }
    }
</style>
<div class="app-header">
    <div class="logo">BookReviewTracker</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="books.php">Browse Books</a>
        <a href="my_library.php">My Library</a>
        
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>My Library</h1>

    <!-- Currently Reading -->
    <div class="section">
        <div class="section-header"><div class="section-title">Currently Reading</div></div>
        <div class="books-row">
            <?php if(count($currently_reading) > 0): ?>
                <?php foreach($currently_reading as $book): ?>
                    <div class="book" onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
                        <div class="book-cover" style="background-image: url('<?php echo $book['cover_url']; ?>');"></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-shelf">No books currently reading.</div>
            <?php endif; ?>
        </div>
        <div class="shelf"></div>
    </div>

    <!-- Next Up -->
    <div class="section">
        <div class="section-header"><div class="section-title">Next Up</div></div>
        <div class="books-row">
            <?php if(count($next_up) > 0): ?>
                <?php foreach($next_up as $book): ?>
                    <div class="book" onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
                        <div class="book-cover" style="background-image: url('<?php echo $book['cover_url']; ?>');"></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-shelf">Your Next Up shelf is empty.</div>
            <?php endif; ?>
        </div>
        <div class="shelf"></div>
    </div>

    <!-- Finished -->
    <div class="section">
        <div class="section-header"><div class="section-title">Finished</div></div>
        <div class="books-row">
            <?php if(count($finished) > 0): ?>
                <?php foreach($finished as $book): ?>
                    <div class="book" onclick="location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
                        <div class="book-cover" style="background-image: url('<?php echo $book['cover_url']; ?>');"></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-shelf">No finished books yet.</div>
            <?php endif; ?>
        </div>
        <div class="shelf"></div>
    </div>
</div>

<div class="app-footer">© 2026 BookReviewTracker — Your personal reading journey</div>

</body>
</html>
