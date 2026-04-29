<?php
require 'db.php';

// Get issued books along with student names and return dates.
$sql = 'SELECT i.Issue_ID, s.Name AS Student_Name, b.Title AS Book_Title, i.Issue_Date, i.Return_Date FROM Issue i JOIN Student s ON i.Student_ID = s.Student_ID JOIN Book b ON i.Book_ID = b.Book_ID ORDER BY i.Issue_Date DESC';
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Issued Books - Library</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="page-container">
    <div class="card">
      <div class="navbar">
        <a href="dashboard.html">Dashboard</a>
        <a href="books.php">Books</a>
        <a href="students.php">Students</a>
        <a href="report.html">Project Report</a>
      </div>
      <h1>Issued Books</h1>
      <p>Live issue records with student names, book titles, and return dates.</p>
      <div class="card-box">
        <table class="table">
          <thead>
            <tr>
              <th>Issue ID</th>
              <th>Student</th>
              <th>Book</th>
              <th>Issue Date</th>
              <th>Return Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['Issue_ID']); ?></td>
                  <td><?php echo htmlspecialchars($row['Student_Name']); ?></td>
                  <td><?php echo htmlspecialchars($row['Book_Title']); ?></td>
                  <td><?php echo htmlspecialchars($row['Issue_Date']); ?></td>
                  <td><?php echo htmlspecialchars($row['Return_Date'] ?: 'Not returned'); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5">No issue records found in the library database.</td>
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
$conn->close();
?>
