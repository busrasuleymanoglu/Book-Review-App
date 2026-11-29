USE book_review_app;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(250) NOT NULL,
    author VARCHAR(150) NOT NULL,
    genre VARCHAR(100),
    year INT
);

CREATE TABLE reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    user_id INT,
    book_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@test.com', '123456', 'admin'),
('Normal User', 'user@test.com', '123456', 'user');

INSERT INTO books (title, author, genre, year) VALUES
('The Silent Patient', 'Alex Michaelides', 'Thriller', 2019),
('Atomic Habits', 'James Clear', 'Self-help', 2018),
('It Ends With Us', 'Colleen Hoover', 'Romance', 2016),
('The Midnight Library', 'Matt Haig', 'Fiction', 2020),
('The Seven Husbands of Evelyn Hugo', 'Taylor Jenkins Reid', 'Fiction', 2017),
('Verity', 'Colleen Hoover', 'Thriller', 2018),
('Where the Crawdads Sing', 'Delia Owens', 'Mystery', 2018),
('The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'Self-help', 2016),
('A Good Girl''s Guide to Murder', 'Holly Jackson', 'Mystery', 2019),
('The Song of Achilles', 'Madeline Miller', 'Fantasy', 2011);

INSERT INTO reviews (rating, comment, user_id, book_id) VALUES
(5, 'Absolutely gripping and impossible to put down!', 2, 1),
(5, 'This book changed my habits completely!', 2, 2),
(4, 'Beautiful and emotional story.', 2, 4);