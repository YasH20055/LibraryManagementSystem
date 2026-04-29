DROP DATABASE IF EXISTS library_db;
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Create table to store student details
CREATE TABLE Student (
    Student_ID INT NOT NULL PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Branch VARCHAR(50) NOT NULL,
    Semester TINYINT NOT NULL
);

-- Create table to store book details
CREATE TABLE Book (
    Book_ID INT NOT NULL PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Author VARCHAR(100) NOT NULL,
    Publisher VARCHAR(100) NOT NULL
);

-- Create table to store book issue records
CREATE TABLE Issue (
    Issue_ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Student_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    Issue_Date DATE NOT NULL,
    Return_Date DATE,
    FOREIGN KEY (Student_ID) REFERENCES Student(Student_ID),
    FOREIGN KEY (Book_ID) REFERENCES Book(Book_ID)
);

-- Sample data for Student table
INSERT INTO Student (Student_ID, Name, Branch, Semester)
VALUES
  (1, 'Rahul Sharma', 'CSE', 4),
  (2, 'Priya Singh', 'ECE', 6),
  (3, 'Neha Patel', 'ME', 2),
  (4, 'Amit Verma', 'CE', 3);

-- Sample data for Book table
INSERT INTO Book (Book_ID, Title, Author, Publisher)
VALUES
  (101, 'DBMS Concepts', 'Abraham Silberschatz', 'McGraw Hill'),
  (102, 'Operating Systems', 'Andrew S. Tanenbaum', 'Wiley'),
  (103, 'English Grammar', 'Wren & Martin', 'S. Chand'),
  (104, 'Data Structures', 'Seymour Lipschutz', 'Scholastic');

-- Sample issue records linking students to books
INSERT INTO Issue (Student_ID, Book_ID, Issue_Date, Return_Date)
VALUES
  (1, 101, '2026-04-15', '2026-05-03'),
  (2, 102, '2026-04-20', NULL),
  (1, 104, '2026-04-22', NULL);


