<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function ensure_admin(){
  if (empty($_SESSION['admin_logged_in'])){
    header('Location: login.php?next=admin.php');
    exit;
  }
}