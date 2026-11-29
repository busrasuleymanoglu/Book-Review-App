# BookReviewTracker

A full-stack web application for tracking your reading journey. Users can browse books, keep a personal digital library, and write reviews with star ratings.

Built as a team project for **CS2111** at Effat University (Spring 2026).

## Features

- **Accounts:** register, log in and log out, with separate user and admin roles
- **Book catalogue:** browse books and open a detail page for each one
- **Personal library:** sort books into *Currently Reading*, *Next Up* and *Finished*, shown on a visual bookshelf
- **Reviews:** write reviews and rate books with an interactive star rating
- **Homepage carousel:** a scrolling showcase of books

## Tech stack

| Technology | Used for |
|---|---|
| HTML5, CSS3 | Page structure, styling, responsive bookshelf design |
| JavaScript | Form validation, star rating widget |
| PHP (MySQLi) | Server-side logic, authentication, database operations |
| MySQL | Users, books, reviews and library data |
| XAMPP | Local development server |

## Team

| Member | Role |
|---|---|
| Amira Atiah | Frontend: HTML/CSS design, JavaScript validation, responsive layout, bookshelf UI |
| Busra Suleymanoglu | Backend: database design, PHP logic, authentication, CRUD operations |

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this folder into `xampp/htdocs/`.
3. Open http://localhost/phpmyadmin, create a database named `book_review_app`, and import `book_review_app.sql`.
4. Visit http://localhost/book-review-app/.

Demo accounts (test data only): `admin@test.com` and `user@test.com`, password `123456`.

## Documentation

- [Project report (PDF)](https://busrasuleymanoglu.github.io/files/book-review-report.pdf)
- [Presentation slides (PDF)](https://busrasuleymanoglu.github.io/files/book-review-slides.pdf)
