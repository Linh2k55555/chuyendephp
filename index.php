<?php
session_start();
if (isset($_SESSION['user'])) {
  header("Location: frontend/home2.php");
} else {
  header("Location: frontend/home1.php");
}
