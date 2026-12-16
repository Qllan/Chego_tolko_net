<?php
require_once "db.php";

$error = false;
$login = '';

if (isset($_POST['login'], $_POST['password'])) {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $user = avtoriz($login, $password);

    if ($user) {
        $_SESSION['cur_user'] = $user;

        if ($user['role'] == 'admin') {
            header('Location: adminpanel.php');
        } else {
            header('Location: account.php');
        }
        exit;
    } else {
        $error = true;
    }
}

include "header.php";
?>

<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-5">
    <div class="card">
      <div class="card-header">
        Авторизация
      </div>
      <div class="card-body">
        <?php if (isset($_GET['ok'])): ?>
          <div class="alert alert-success">
            Регистрация прошла успешно! Теперь войдите в аккаунт.
          </div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label for="inputLogin" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" id="inputLogin" value="<?= htmlspecialchars($login) ?>" required>
          </div>

          <div class="mb-3">
            <label for="inputPassword" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" id="inputPassword" required>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger py-2">
              Неверный логин или пароль! Введите корректные данные.
            </div>
          <?php endif; ?>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="submit" class="btn btn-primary">Войти</button>
            <a href="register.php">Еще не зарегистрированы? Регистрация</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>
