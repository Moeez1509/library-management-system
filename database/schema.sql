CREATE DATABASE IF NOT EXISTS librarydb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE librarydb;

CREATE TABLE IF NOT EXISTS tbl_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(120) NOT NULL UNIQUE,
    Status TINYINT(1) NOT NULL DEFAULT 1,
    CreationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    AuthorName VARCHAR(160) NOT NULL UNIQUE,
    creationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    BookName VARCHAR(220) NOT NULL,
    CatId INT NOT NULL,
    AuthorId INT NOT NULL,
    ISBNNumber VARCHAR(40) NOT NULL UNIQUE,
    BookPrice DECIMAL(10,2) NOT NULL DEFAULT 0,
    Quantity INT NOT NULL DEFAULT 1,
    RackNumber VARCHAR(40) DEFAULT NULL,
    BookImage VARCHAR(255) DEFAULT NULL,
    Status TINYINT(1) NOT NULL DEFAULT 1,
    RegDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (CatId) REFERENCES tbl_categories(id),
    FOREIGN KEY (AuthorId) REFERENCES tbl_authors(id)
);

CREATE TABLE IF NOT EXISTS tbl_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    StudentId VARCHAR(50) NOT NULL UNIQUE,
    FullName VARCHAR(160) NOT NULL,
    EmailId VARCHAR(160) NOT NULL UNIQUE,
    MobileNumber VARCHAR(30) DEFAULT NULL,
    Password VARCHAR(255) NOT NULL,
    Status TINYINT(1) NOT NULL DEFAULT 0,
    RegDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_issuedbook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    BookId INT NOT NULL,
    StudentId INT NOT NULL,
    IssuesDate DATE NOT NULL,
    DueDate DATE NOT NULL,
    ReturnDate DATE DEFAULT NULL,
    ReturnStatus TINYINT(1) NOT NULL DEFAULT 0,
    fine DECIMAL(10,2) NOT NULL DEFAULT 0,
    FinePaid TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (BookId) REFERENCES tbl_books(id),
    FOREIGN KEY (StudentId) REFERENCES tbl_students(id)
);

CREATE TABLE IF NOT EXISTS tbl_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    AdminEmail VARCHAR(160) NOT NULL UNIQUE,
    UserName VARCHAR(80) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    CreationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_book_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    BookId INT NOT NULL,
    StudentId INT NOT NULL,
    RequestDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Status ENUM('Pending', 'Approved', 'Rejected', 'Issued') NOT NULL DEFAULT 'Pending',
    AdminNote VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (BookId) REFERENCES tbl_books(id),
    FOREIGN KEY (StudentId) REFERENCES tbl_students(id)
);

INSERT IGNORE INTO tbl_admin (AdminEmail, UserName, Password)
VALUES ('admin@example.com', 'admin', '$2y$10$hy4Jrvwn9.CvYeEYRLZ.wOmFOsQSRu3B9eFFwSYY4LPF9fBWhEN.C');

INSERT IGNORE INTO tbl_categories (id, CategoryName, Status) VALUES
(1, 'Computer Science', 1),
(2, 'Fiction', 1),
(3, 'Business', 1);

INSERT IGNORE INTO tbl_authors (id, AuthorName) VALUES
(1, 'Robert C. Martin'),
(2, 'George Orwell'),
(3, 'Peter Drucker');

INSERT IGNORE INTO tbl_books (BookName, CatId, AuthorId, ISBNNumber, BookPrice, Quantity, RackNumber, BookImage) VALUES
('Clean Code', 1, 1, '9780132350884', 45.00, 5, 'A1', NULL),
('Nineteen Eighty-Four', 2, 2, '9780451524935', 18.00, 4, 'B2', NULL),
('The Effective Executive', 3, 3, '9780060833459', 22.00, 3, 'C1', NULL);
