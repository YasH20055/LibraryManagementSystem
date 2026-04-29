<?php
// Step 1: Include the database connection file
require 'db.php';

// Step 2: Define the SQL query to select all rows from the Book table
$sql = 'SELECT Book_ID, Title, Author, Publisher FROM Book ORDER BY Book_ID';

// Step 3: Execute the query using the database connection
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Books - Library</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="page-container">
    <div class="card">
      <div class="navbar">
        <a href="dashboard.html">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="issues.php">Issued Books</a>
        <a href="report.html">Project Report</a>
      </div>
      <h1>Books</h1>
      <p>Live list of books loaded from the MySQL database.</p>
      <div class="card-box">
        <table class="table">
          <thead>
            <tr>
              <th>Book ID</th>
              <th>Title</th>
              <th>Author</th>
              <th>Publisher</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Step 4: Check if the query returned any results
            if ($result && $result->num_rows > 0):
              // Step 5: Loop through each row and display the data in table rows
              while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['Book_ID']); ?></td>
                  <td><?php echo htmlspecialchars($row['Title']); ?></td>
                  <td><?php echo htmlspecialchars($row['Author']); ?></td>
                  <td><?php echo htmlspecialchars($row['Publisher']); ?></td>
                </tr>
              <?php
              endwhile;
            else:
              // Step 6: If no results, display a message
            ?>
              <tr>
                <td colspan="4">No books found in the library database.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p class="footer">Data is fetched live from the library_db database.</p>
    </div>
  </div>
</body>
</html>
<?php
// Step 7: Close the database connection
$conn->close();
?>
