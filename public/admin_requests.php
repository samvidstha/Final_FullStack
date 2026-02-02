<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? "")!="admin"){
  header("Location:login.php");
  exit;
}

/* CSRF TOKEN (used for approve/reject links) */
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$msg = "";

/* APPROVE REQUEST */
if(isset($_GET['approve'])){
  $id = (int)($_GET['approve'] ?? 0);
  $token = $_GET['csrf_token'] ?? "";

  if($token !== $_SESSION['csrf_token']){
    $msg = "Invalid request token.";
  } else {
    $stmt = $conn->prepare("SELECT * FROM book_requests WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $req = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if($req){
      $title  = $req['title'];
      $author = $req['author'];
      $genre  = $req['genre'];
      $year_i = (int)$req['year'];

      /* Insert into books (default copies = 1) */
      $ins = $conn->prepare("
        INSERT INTO books (title, author, genre, year, total_copies, available_copies)
        VALUES (?, ?, ?, ?, 1, 1)
      ");
      $ins->bind_param("sssi", $title, $author, $genre, $year_i);
      $ins->execute();
      $ins->close();

      /* Delete request */
      $del = $conn->prepare("DELETE FROM book_requests WHERE id = ?");
      $del->bind_param("i", $id);
      $del->execute();
      $del->close();

      header("Location:admin_requests.php");
      exit;
    } else {
      $msg = "Request not found.";
    }
  }
}

/* REJECT REQUEST */
if(isset($_GET['reject'])){
  $id = (int)($_GET['reject'] ?? 0);
  $token = $_GET['csrf_token'] ?? "";

  if($token !== $_SESSION['csrf_token']){
    $msg = "Invalid request token.";
  } else {
    $del = $conn->prepare("DELETE FROM book_requests WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();

    header("Location:admin_requests.php");
    exit;
  }
}

/* Load requests with username */
$list = $conn->prepare("
  SELECT br.id, br.title, br.author, br.genre, br.year, u.name AS username
  FROM book_requests br
  JOIN users u ON u.id = br.user_id
  ORDER BY br.id DESC
");
$list->execute();
$res = $list->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Book Requests</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="admin_dashboard.php">Books</a>
    <a href="add_book.php">Add Book</a>
    <a href="admin_requests.php">Requests</a>
    <a href="search.php">Search</a>
    <a href="logout.php">Logout</a>
    <span class="logged-user">Logged in: Admin</span>
  </div>
</div>

<div class="container">
  <h2>Book Requests</h2>

  

  <div class="card">
    <table>
      <tr>
        <th>Requested By</th>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Actions</th>
      </tr>

      <?php
      if($res && $res->num_rows > 0){
        while($r = $res->fetch_assoc()){
          $rid = (int)$r['id'];
          $user = htmlspecialchars($r['username']);
          $title = htmlspecialchars($r['title']);
          $author = htmlspecialchars($r['author']);
          $genre = htmlspecialchars($r['genre']);
          $year = htmlspecialchars($r['year']);

          $t = urlencode($_SESSION['csrf_token']);

          echo "<tr>
            <td>{$user}</td>
            <td>{$title}</td>
            <td>{$author}</td>
            <td>{$genre}</td>
            <td>{$year}</td>
            <td>
              <a class='link-btn'
                 href='admin_requests.php?approve={$rid}&csrf_token={$t}'
                 onclick=\"return confirm('Approve and add this book?')\">Approve</a>
              <a class='link-btn'
                 href='admin_requests.php?reject={$rid}&csrf_token={$t}'
                 onclick=\"return confirm('Reject this request?')\">Reject</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='6'>No requests found.</td></tr>";
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>

<?php $list->close(); ?>