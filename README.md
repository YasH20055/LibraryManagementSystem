# Library Management System

## Overview
This mini project includes a MySQL database schema, sample SQL queries, a simple HTML/CSS frontend, and a markdown report for viva presentation.

## Files
- `schema.sql`: MySQL database creation script with tables `Student`, `Book`, and `Issue`.
- `queries.sql`: Example SQL queries demonstrating joins, aggregation, and search.
- `report.md`: Project overview, normalization details, and viva-friendly explanation.
- `interface/`: Frontend files and PHP backend pages.
  - `login.html`, `dashboard.html`, `search.html`, `report.html`, `style.css`
  - `db.php`: PHP database connection helper.
  - `books.php`, `students.php`, `issues.php`: Dynamic pages showing live data from MySQL.

## How to Run

### 1. Load the database
1. Install MySQL if needed.
2. Open a MySQL client and run:
   ```sql
   SOURCE /home/yash/Desktop/LibraryManagementSystem/schema.sql;
   ```
3. Confirm the tables were created with:
   ```sql
   SHOW TABLES;
   ```

### 2. View the frontend
1. Run a local PHP server from the project folder:
   ```bash
   cd /home/yash/Desktop/LibraryManagementSystem/interface
   php -S localhost:8000
   ```
2. Open `http://localhost:8000/login.html` in your browser.
3. Use the navigation links to open `books.php`, `students.php`, and `issues.php`.

### 3. Explore SQL queries
1. Open `queries.sql` in a text editor.
2. Run the queries in your MySQL client to see results from the sample data.

## Notes
- Use a PHP server to see live database pages (`books.php`, `students.php`, and `issues.php`).
- The SQL files provide the database schema and sample data.
- The HTML pages support presentation and navigation, while PHP pages fetch real data from MySQL.

## Recommended Presentation Points
- Explain table relationships using the ER diagram in `report.md`.
- Show how `Issue` connects `Student` and `Book` with foreign keys.
- Demonstrate one join query and one aggregation query during viva.
