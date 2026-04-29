<?php
require 'db.php';

// Get all students from the Student table.
$sql = 'SELECT Student_ID, Name, Branch, Semester FROM Student ORDER BY Student_ID';
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students - Library</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="page-container">
    <div class="card">
      <div class="navbar">
        <a href="dashboard.html">Dashboard</a>
        <a href="books.php">Books</a>
        <a href="issues.php">Issued Books</a>
        <a href="report.html">Project Report</a>
      </div>
      <h1>Students</h1>
      <p>Live student records loaded from the MySQL database.</p>
      <div class="card-box">
        <table class="table">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Branch</th>
              <th>Semester</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['Student_ID']); ?></td>
                  <td><?php echo htmlspecialchars($row['Name']); ?></td>
                  <td><?php echo htmlspecialchars($row['Branch']); ?></td>
                  <td><?php echo htmlspecialchars($row['Semester']); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4">No students found in the library database.</td>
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
