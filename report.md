# Library Management System

## Problem Statement
Manual library record keeping is slow and error-prone. The library needs a small system to store student records, book records, and book issue history so reports are easy to generate.

## Objectives
- Create a MySQL database for library data.
- Define clear relationships using primary and foreign keys.
- Write SQL queries for joins and aggregation.
- Show normalization up to 3NF.
- Provide a beginner-friendly HTML/CSS frontend for presentation.

## ER Diagram

Student (Student_ID) —< Issue (Issue_ID) >— Book (Book_ID)

- One student can issue multiple books.
- One book can be issued in different issue records.
- The `Issue` table connects students and books.

## Tables

### Student
- `Student_ID` (PK)
- `Name`
- `Branch`
- `Semester`

### Book
- `Book_ID` (PK)
- `Title`
- `Author`
- `Publisher`

### Issue
- `Issue_ID` (PK)
- `Student_ID` (FK → Student.Student_ID)
- `Book_ID` (FK → Book.Book_ID)
- `Issue_Date`
- `Return_Date`

## Queries
Important queries in `queries.sql`:
- Show all students.
- List books issued by a student using a join.
- Count of books issued per student using aggregation.
- Show issue records with student and book details.

## Normalization
The design follows normalization rules:
- 1NF: Each table stores atomic values and rows are unique.
- 2NF: All non-key fields depend on the table's primary key.
- 3NF: There is no transitive dependency; every non-key attribute depends only on the key.

## Conclusion
This project is good for viva because it demonstrates:
- database design and relationships,
- meaningful SQL queries,
- and a simple frontend to explain the solution clearly.

