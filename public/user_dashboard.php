<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? "")!="user"){
  header("Location:login.php");
  exit;
}

/* ===== TOTAL BOOK COUNT ===== */
$countRes = $conn->query("SELECT COUNT(*) AS total FROM books");
$countRow = $countRes->fetch_assoc();
$totalBooks = (int)$countRow['total'];

/* ===== PAGINATION ===== */
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

/* ===== COUNT FOR PAGINATION ===== */
$totalPages = (int)ceil($totalBooks / $limit);

/* ===== FETCH BOOKS ===== */
$stmt = $conn->prepare("
  SELECT * FROM books
  ORDER BY id DESC
  LIMIT ? OFFSET ?
");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="user_dashboard.php">Books</a>
    <a href="user_request.php">Request Book</a>
    <a href="search.php">Search</a>
    <a href="logout.php">Logout</a>
    <span class="logged-user">Logged in: <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
  </div>
</div>

<div class="container">
  <h2>Available Books</h2>

  <!-- TOTAL BOOK COUNT CARD -->
  <div class="stats-card">
    <div class="stats-label">Total Books Available</div>
    <div class="stats-number"><?= $totalBooks ?></div>
  </div>

  <div class="card">
    <table>
      <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Available Copies</th>
      </tr>

      <?php while($b = $res->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($b['title']) ?></td>
          <td><?= htmlspecialchars($b['author']) ?></td>
          <td><?= htmlspecialchars($b['genre']) ?></td>
          <td style="text-align:center;"><?= (int)$b['year'] ?></td>
          <td style="text-align:center;"><?= (int)$b['available_copies'] ?></td>
        </tr>
      <?php endwhile; ?>
    </table>

    <div class="pagination" style="margin-top:18px;">
      <?php if($page > 1): ?>
        <a href="?page=<?= $page-1 ?>" class="link-btn">Previous</a>
      <?php endif; ?>

      <?php for($i=1; $i<=$totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="link-btn"><?= $i ?></a>
      <?php endfor; ?>

      <?php if($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>" class="link-btn">Next</a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>

<?php $stmt->close(); ?>