<?php
include "header.php";
?>

<div class="row align-items-center g-4 mt-2">
  <div class="col-12 col-lg-6">
    <img src="images/04.png" height="55" alt="Банкетам.Нет" class="mb-3">
    <h1>Портал «Банкетам.Нет»</h1>
    <p class="mt-3">
      Портал «Банкетам.Нет» представляет собой информационную систему для бронирования помещений для проведения банкетов.
      Вы можете выбрать подходящую площадку: зал, ресторан, летняя веранда или закрытая веранда.
      Для работы с системой пользователю потребуется регистрация.
    </p>

    <div class="d-flex flex-wrap gap-2 mt-4">
      <?php if ($cur_user): ?>
        <?php if ($cur_user['role'] == 'admin'): ?>
          <a href="adminpanel.php" class="btn btn-primary">Админ-панель</a>
        <?php else: ?>
          <a href="create_order.php" class="btn btn-primary">Оформить заявку</a>
          <a href="account.php" class="btn btn-outline-primary">Личный кабинет</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="register.php" class="btn btn-primary">Регистрация</a>
        <a href="login.php" class="btn btn-outline-primary">Вход</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div id="carouselMain" class="carousel slide banquet-slider rounded overflow-hidden shadow-sm" data-bs-ride="carousel" data-bs-interval="3000">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/1671649122_idei-club-p-veranda-.jpg" class="d-block w-100" alt="Летняя веранда">
        </div>
        <div class="carousel-item">
          <img src="images/3505f015e0d26644e8e4c.jpg" class="d-block w-100" alt="Закрытая веранда">
        </div>
        <div class="carousel-item">
          <img src="images/1686676944_elles-top-p-letnyaya-ploshcha.jpg" class="d-block w-100" alt="Ресторан">
        </div>
        <div class="carousel-item">
          <img src="images/339037.jpeg" class="d-block w-100" alt="Банкетный зал">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselMain" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Назад</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselMain" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Вперед</span>
      </button>
    </div>
  </div>
</div>

<div class="row g-3 mt-4">
  <div class="col-12 col-sm-6 col-lg-3">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">Зал</h5>
        <p class="card-text text-muted small">Просторный банкетный зал для свадеб, юбилеев и корпоративов.</p>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">Ресторан</h5>
        <p class="card-text text-muted small">Уютный ресторан с праздничным меню и обслуживанием.</p>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">Летняя веранда</h5>
        <p class="card-text text-muted small">Открытая веранда на свежем воздухе для теплых вечеров.</p>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">Закрытая веранда</h5>
        <p class="card-text text-muted small">Панорамная веранда с комфортной температурой в любое время года.</p>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>
