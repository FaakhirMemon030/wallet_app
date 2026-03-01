<?php
require_once 'config/db.php';
require_once 'config/safepay.php';

// fetch creators
$creators = $pdo->query("SELECT id, name FROM users WHERE role='creator' ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Your Baaji ?> – SuperChat</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

  <!-- Header -->
  <div class="card" style="text-align:center">
    <h1>🔥 <?= Wallet?></h1>
    <p>Support Your Baaji with SuperChat</p>

    <?php if(isset($_SESSION['uid'])): ?>
      <p>Welcome, <b><?= $_SESSION['role'] ?></b></p>
      <?php if($_SESSION['role']==='creator'): ?>
        <a href="creator/dashboard.php" class="btn">Creator Dashboard</a>
      <?php elseif($_SESSION['role']==='admin'): ?>
        <a href="admin/dashboard.php" class="btn">Admin Panel</a>
      <?php else: ?>
        <a href="viewer/send-superchat.php" class="btn">Send SuperChat</a>
      <?php endif; ?>
      <br><br>
      <a href="logout.php" style="color:#f87171">Logout</a>
    <?php else: ?>
      <a href="auth/login.php" class="btn">Login</a>
      <a href="auth/register.php" class="btn" style="margin-left:5px">Register</a>
    <?php endif; ?>
  </div>

  <!-- Creator List -->
  <h2 style="margin-top:20px">🎥 Live / Available Creators</h2>

  <?php if($creators): foreach($creators as $c): ?>
    <div class="card">
      <h3><?= htmlspecialchars($c['name']) ?></h3>
      <p>Support this creator with SuperChat</p>
      <a href="viewer/send-superchat.php?creator_id=<?= $c['id'] ?>" class="btn">Send SuperChat</a>
    </div>
  <?php endforeach; else: