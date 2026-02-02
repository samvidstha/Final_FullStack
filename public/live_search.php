<?php
include "../config/db.php";

$conds = [];
$params = [];
$types = "";

if(!empty($_GET['title'])){
  $conds[] = "title LIKE ?";
  $params[] = "%".$_GET['title']."%";
  $types .= "s";
}
if(!empty($_GET['author'])){
  $conds[] = "author LIKE ?";
  $params[] = "%".$_GET['author']."%";
  $types .= "s";
}
if(!empty($_GET['genre'])){
  $conds[] = "genre LIKE ?";
  $params[] = "%".$_GET['genre']."%";
  $types .= "s";
}

/* Year should be numeric and treated as int */
if(!empty($_GET['year']) && ctype_digit($_GET['year'])){
  $conds[] = "year = ?";
  $params[] = (int)$_GET['year'];
  $types .= "i";
}

$sql = "SELECT * FROM books";
if(count($conds) > 0){
  $sql .= " WHERE " . implode(" AND ", $conds);
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if(!$stmt){
  echo "<div class='error'>Search failed. Please try again.</div>";
  exit;
}

if(count($params) > 0){
  $bind = [];
  $bind[] = $types;
  for($i=0; $i<count($params); $i++){
    $bind[] = &$params[$i];
  }
  call_user_func_array([$stmt, 'bind_param'], $bind);
}

$stmt->execute();
$res = $stmt->get_result();

echo "<table>
<tr>
  <th>Title</th>
  <th>Author</th>
  <th>Genre</th>
  <th>Year</th>
</tr>";

if($res && $res->num_rows > 0){
  while($b = $res->fetch_assoc()){
    $title  = htmlspecialchars($b['title'] ?? "", ENT_QUOTES, 'UTF-8');
    $author = htmlspecialchars($b['author'] ?? "", ENT_QUOTES, 'UTF-8');
    $genre  = htmlspecialchars($b['genre'] ?? "", ENT_QUOTES, 'UTF-8');
    $year   = htmlspecialchars($b['year'] ?? "", ENT_QUOTES, 'UTF-8');

    echo "<tr>
      <td>{$title}</td>
      <td>{$author}</td>
      <td>{$genre}</td>
      <td style='text-align:center;'>{$year}</td>
    </tr>";
  }
} else {
  echo "<tr><td colspan='4'>No results found.</td></tr>";
}

echo "</table>";
$stmt->close();