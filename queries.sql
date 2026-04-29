-- 1. Show all students
SELECT Student_ID, Name, Branch, Semester
FROM Student
ORDER BY Student_ID;

-- 2. List books issued by a student (join Student, Issue, Book)
SELECT
  s.Student_ID,
  s.Name AS Student_Name,
  b.Book_ID,
  b.Title AS Book_Title,
  i.Issue_Date,
  i.Return_Date
FROM Issue i
JOIN Student s ON i.Student_ID = s.Student_ID
JOIN Book b ON i.Book_ID = b.Book_ID
ORDER BY s.Student_ID, i.Issue_Date;

-- 3. Count of books issued per student (aggregation)
SELECT
  s.Student_ID,
  s.Name,
  COUNT(i.Book_ID) AS Books_Issued
FROM Student s
LEFT JOIN Issue i ON s.Student_ID = i.Student_ID
GROUP BY s.Student_ID, s.Name
ORDER BY Books_Issued DESC;

-- 4. Normalize data up to 3NF
-- Student, Book, and Issue are separate tables.
-- Each table stores only attributes related to a single entity.
-- There is no duplication of student or book data inside Issue.
-- All non-key attributes depend on the primary key of their own table.

-- 5. Show all issue records with student and book details
SELECT
  i.Issue_ID,
  s.Name AS Student_Name,
  b.Title AS Book_Title,
  i.Issue_Date,
  i.Return_Date
FROM Issue i
JOIN Student s ON i.Student_ID = s.Student_ID
JOIN Book b ON i.Book_ID = b.Book_ID;


