<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user'])){
  header("Location:login.php");
  exit;
}

$role = $_SESSION['user']['role'] ?? "user";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Live Search Books</title>
  <link rel="stylesheet" href="../assets/css/style.css">

  <script>
    function liveSearch() {
      const title  = document.getElementById("title").value;
      const author = document.getElementById("author").value;
      const genre  = document.getElementById("genre").value;
      const year   = document.getElementById("year").value;

      const params = new URLSearchParams({ title, author, genre, year });

      const xhr = new XMLHttpRequest();
      xhr.open("GET", "live_search.php?" + params.toString(), true);

      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
          if (xhr.status === 200) {
            document.getElementById("results").innerHTML = xhr.responseText;
          } else {
            document.getElementById("results").innerHTML = "<p class='error'>Search failed. Try again.</p>";
          }
        }
      };

      xhr.send();
    }

    window.onload = function() {
      liveSearch(); // load latest books immediately
    };
  </script>
</head>
<body>

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <?php if($role === "admin"): ?>
      <a href="admin_dashboard.php">Books</a>
      <a href="add_book.php">Add Book</a>
      <a href="admin_requests.php">Requests</a>
      <a href="search.php">Search</a>
      <a href="logout.php">Logout</a>
      <span class="logged-user">Logged in: Admin</span>
    <?php else: ?>
      <a href="user_dashboard.php">Books</a>
      <a href="user_request.php">Request Book</a>
      <a href="search.php">Search</a>
      <a href="logout.php">Logout</a>
      <span class="logged-user">Logged in: <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
    <?php endif; ?>
  </div>
</div>

<div class="container">
  <h2>Search Books</h2>

  <div class="form-box">
    <input id="title"  placeholder="Book Name" onkeyup="liveSearch()">
    <input id="author" placeholder="Author" onkeyup="liveSearch()">
    <input id="genre"  placeholder="Genre / Category" onkeyup="liveSearch()">
    <input id="year"   placeholder="Year (e.g. 2020)" onkeyup="liveSearch()">
    <p style="margin-top:24px; color:#bcbcbc;">Results update automatically as you type.</p>
  </div>

  <div class="card" id="results" style="margin-top: 30px;">
    <!-- LIVE RESULTS WILL APPEAR HERE -->
  </div>
</div>

</body>
</html>