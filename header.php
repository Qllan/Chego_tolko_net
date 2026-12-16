<?php
require_once "db.php";
$cur_user = isset($_SESSION['cur_user']) ? $_SESSION['cur_user'] : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Банкетам.Нет</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="images/icon2.svg" height="30" alt="логотип">
      <span>Банкетам.Нет</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Меню">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Главная</a>
        </li>

        <?php if ($cur_user): ?>
          <?php if ($cur_user['role'] == 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link" href="adminpanel.php">Админ-панель</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="account.php">Личный кабинет</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="create_order.php">Оформить заявку</a>
            </li>
          <?php endif; ?>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Вход</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php">Регистрация</a>
          </li>
        <?php endif; ?>
      </ul>

      <?php if ($cur_user): ?>
        <div class="d-flex align-items-center gap-2">
          <span class="small text-muted"><?= htmlspecialchars($cur_user['fio']) ?></span>
          <a href="logout.php" class="btn btn-outline-danger btn-sm">Выход</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container my-4">
