<?php
require_once "db.php";

$errors = [];
$login = '';
$fio = '';
$phone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $fio = trim($_POST['fio'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($login == '') {
        $errors['login'] = 'Введите логин';
    } elseif (!preg_match('/^[A-Za-z0-9]{6,}$/', $login)) {
        $errors['login'] = 'Логин должен содержать латинские буквы и цифры, минимум 6 символов';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE login = ?");
        mysqli_stmt_bind_param($stmt, "s", $login);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (mysqli_fetch_assoc($res)) {
            $errors['login'] = 'Такой логин уже занят';
        }
    }

    if ($password == '') {
        $errors['password'] = 'Введите пароль';
    } elseif (mb_strlen($password, 'UTF-8') < 8) {
        $errors['password'] = 'Пароль должен быть не менее 8 символов';
    }

    if ($fio == '') {
        $errors['fio'] = 'Введите ФИО';
    }

    if ($phone == '') {
        $errors['phone'] = 'Введите номер телефона';
    } elseif (strlen(preg_replace('/\D/', '', $phone)) < 10) {
        $errors['phone'] = 'Введите корректный номер телефона';
    }

    if ($email == '') {
        $errors['email'] = 'Введите e-mail';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Неверный формат e-mail';
    }

    if (count($errors) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (login, password, fio, phone, email, role) VALUES (?, ?, ?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, "sssss", $login, $hash, $fio, $phone, $email);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: login.php?ok=1');
            exit;
        } else {
            $errors['common'] = 'Ошибка при регистрации';
        }
    }
}

include "header.php";
?>

<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">
    <div class="card">
      <div class="card-header">
        Регистрация
      </div>
      <div class="card-body">
        <p class="card-text text-muted">Для работы с системой необходимо зарегистрироваться.</p>

        <?php if (!empty($errors['common'])): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($errors['common']) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label for="inputLogin" class="form-label">Логин</label>
            <input type="text" name="login" id="inputLogin" class="form-control <?= isset($errors['login']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($login) ?>" required>
            <?php if (isset($errors['login'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['login']) ?></div>
            <?php else: ?>
              <div class="form-text">Латинские буквы и цифры, минимум 6 символов.</div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="inputPassword" class="form-label">Пароль</label>
            <input type="password" name="password" id="inputPassword" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
            <?php if (isset($errors['password'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
            <?php else: ?>
              <div class="form-text">Минимум 8 символов.</div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="inputFio" class="form-label">ФИО</label>
            <input type="text" name="fio" id="inputFio" class="form-control <?= isset($errors['fio']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($fio) ?>" placeholder="Иванов Иван Иванович" required>
            <?php if (isset($errors['fio'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['fio']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="inputPhone" class="form-label">Телефон</label>
            <input type="tel" name="phone" id="inputPhone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($phone) ?>" placeholder="+7(999)-123-45-67" required>
            <?php if (isset($errors['phone'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['phone']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="inputEmail" class="form-label">Email</label>
            <input type="email" name="email" id="inputEmail" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($email) ?>" placeholder="example@mail.ru" required>
            <?php if (isset($errors['email'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
            <a href="login.php">Уже есть аккаунт? Войти</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>
