<?php
require_once "db.php";

if (!isset($_SESSION['cur_user'])) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['cur_user']['role'] == 'admin') {
    header('Location: adminpanel.php');
    exit;
}

$venues = mysqli_query($conn, "SELECT * FROM venues ORDER BY id");
$payments = mysqli_query($conn, "SELECT * FROM payment_methods ORDER BY id");

$errors = [];
$venue_id = '';
$banquet_date = '';
$payment_id = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $venue_id = (int)($_POST['venue_id'] ?? 0);
    $banquet_date = trim($_POST['banquet_date'] ?? '');
    $payment_id = (int)($_POST['payment_method_id'] ?? 0);

    if ($venue_id <= 0) {
        $errors['venue_id'] = 'Выберите помещение';
    }

    $db_date = '';
    if ($banquet_date == '') {
        $errors['banquet_date'] = 'Укажите дату банкета в формате ДД.ММ.ГГГГ';
    } elseif (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $banquet_date)) {
        $errors['banquet_date'] = 'Введите дату в формате ДД.ММ.ГГГГ (например, 25.05.2027)';
    } else {
        $dt = DateTime::createFromFormat('d.m.Y', $banquet_date);
        if (!$dt || $dt->format('d.m.Y') != $banquet_date) {
            $errors['banquet_date'] = 'Указана некорректная дата';
        } else {
            $db_date = $dt->format('Y-m-d');
        }
    }

    if ($payment_id <= 0) {
        $errors['payment_method_id'] = 'Выберите способ оплаты';
    }

    if (count($errors) == 0) {
        $user_id = (int)$_SESSION['cur_user']['id'];
        $status_id = 1;
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, venue_id, banquet_date, payment_method_id, status_id) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisii", $user_id, $venue_id, $db_date, $payment_id, $status_id);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: account.php?created=1');
            exit;
        } else {
            $errors['common'] = 'Не удалось сохранить заявку';
        }
    }
}

include "header.php";
?>

<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">
    <div class="card">
      <div class="card-header">
        Оформление новой заявки
      </div>
      <div class="card-body">
        <?php if (!empty($errors['common'])): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($errors['common']) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label for="venueSelect" class="form-label">Помещение</label>
            <select name="venue_id" id="venueSelect" class="form-select <?= isset($errors['venue_id']) ? 'is-invalid' : '' ?>" required>
              <option value="" disabled <?= $venue_id == '' ? 'selected' : '' ?>>Выберите помещение</option>
              <?php while ($v = mysqli_fetch_assoc($venues)): ?>
                <option value="<?= $v['id'] ?>" <?= $venue_id == $v['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($v['name']) ?>
                </option>
              <?php endwhile; ?>
            </select>
            <?php if (isset($errors['venue_id'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['venue_id']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="banquetDate" class="form-label">Дата начала банкета (ДД.ММ.ГГГГ)</label>
            <input type="text" name="banquet_date" id="banquetDate" class="form-control <?= isset($errors['banquet_date']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($banquet_date) ?>" placeholder="ДД.ММ.ГГГГ" maxlength="10" required>
            <?php if (isset($errors['banquet_date'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['banquet_date']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="paymentSelect" class="form-label">Способ оплаты</label>
            <select name="payment_method_id" id="paymentSelect" class="form-select <?= isset($errors['payment_method_id']) ? 'is-invalid' : '' ?>" required>
              <option value="" disabled <?= $payment_id == '' ? 'selected' : '' ?>>Выберите способ оплаты</option>
              <?php while ($p = mysqli_fetch_assoc($payments)): ?>
                <option value="<?= $p['id'] ?>" <?= $payment_id == $p['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($p['name']) ?>
                </option>
              <?php endwhile; ?>
            </select>
            <?php if (isset($errors['payment_method_id'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($errors['payment_method_id']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Статус</label>
            <input type="text" class="form-control" value="Новая" disabled>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Отправить заявку</button>
            <a href="account.php" class="btn btn-secondary">Назад</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
var dateInput = document.getElementById('banquetDate');
dateInput.addEventListener('input', function () {
    var nums = this.value.replace(/\D/g, '').slice(0, 8);
    if (nums.length > 4) {
        this.value = nums.slice(0, 2) + '.' + nums.slice(2, 4) + '.' + nums.slice(4);
    } else if (nums.length > 2) {
        this.value = nums.slice(0, 2) + '.' + nums.slice(2);
    } else {
        this.value = nums;
    }
});
</script>

<?php
include "footer.php";
?>
