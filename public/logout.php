<?php
// START SESSION
session_start();

// REMOVE ALL SESSION DATA
session_unset();
session_destroy();

// REDIRECT TO HOME PAGE
header("Location:index.php");
exit;
