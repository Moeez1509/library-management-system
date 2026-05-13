USE librarydb;

SET @book_image_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'tbl_books'
      AND COLUMN_NAME = 'BookImage'
);

SET @book_image_sql = IF(
    @book_image_exists = 0,
    'ALTER TABLE tbl_books ADD COLUMN BookImage VARCHAR(255) DEFAULT NULL',
    'SELECT "BookImage column already exists"'
);

PREPARE book_image_stmt FROM @book_image_sql;
EXECUTE book_image_stmt;
DEALLOCATE PREPARE book_image_stmt;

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
