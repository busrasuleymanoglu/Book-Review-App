<?php
session_start();
include("includes/db_connect.php");

$sql = "SELECT * FROM books";
$result = $conn->query($sql);
$books = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Books - BookReviewTracker</title>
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
        font-size: 24px; 
        font-weight: 600; 
        color: #2F2F2F; 
        margin-bottom: 20px; 
    }
    
    .book-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
        gap: 28px; 
    }
    
    .book-card { 
        background: white; 
        border-radius: 8px; 
        overflow: hidden; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
        cursor: pointer; 
        transition: transform 0.2s; 
    }
    
    .book-card:hover { 
        transform: translateY(-5px); 
    }
    
    .book-cover { 
        width: 100%; 
        aspect-ratio: 2 / 3; 
        background-size: cover; 
        background-position: center; 
    }
    
    .book-info { 
        padding: 12px; 
    }
    
    .book-title { 
        font-size: 14px; 
        font-weight: 600; 
        color: #2F2F2F; 
    }
    
    .book-author { 
        font-size: 12px; 
        color: #7A7A7A; 
        margin-top: 4px; 
    }
    
    .app-footer { 
        text-align: center; 
        padding: 20px; 
        font-size: 12px; 
        color: #A0A0A0; 
        background: #EFE7DC; 
        border-top: 1px solid #E0D6C8; 
        margin-top: 20px; 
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
            font-size: 22px;
            text-align: center;
        }
        
        .book-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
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
        
        .book-grid {
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 15px;
        }
        
        .book-title {
            font-size: 12px;
        }
        
        .book-author {
            font-size: 10px;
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
    <h1>Book Catalog</h1>
    <div class="book-grid">
        <?php foreach($books as $book): ?>
            <div class="book-card" onclick="window.location.href='book_detail.php?id=<?php echo $book['book_id']; ?>'">
                <div class="book-cover" style="background-image: url('<?php echo $book['cover_url']; ?>');"></div>
                <div class="book-info">
                    <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
                    <div class="book-author">by <?php echo htmlspecialchars($book['author']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="app-footer">
    © 2026 BookReviewTracker — Your personal reading journey
</div>

</body>
</html>
