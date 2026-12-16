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

$user = $_SESSION['cur_user'];
$user_id = (int)$user['id'];
$msg = '';
$err = '';

if (isset($_GET['created'])) {
    $msg = 'Заявка успешно отправлена на согласование администратору!';
}

if (isset($_POST['send_review'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 5);
    $comment = trim($_POST['review_text'] ?? '');

    if ($order_id > 0 && $comment != '') {
        $check = mysqli_prepare($conn, "SELECT o.id, s.name AS status_name, r.id AS review_id
                                        FROM orders o
                                        JOIN statuses s ON s.id = o.status_id
                                        LEFT JOIN reviews r ON r.order_id = o.id
                                        WHERE o.id = ? AND o.user_id = ?");
        mysqli_stmt_bind_param($check, "ii", $order_id, $user_id);
        mysqli_stmt_execute($check);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($check));

        if ($row && $row['status_name'] != 'Новая' && empty($row['review_id'])) {
            $ins = mysqli_prepare($conn, "INSERT INTO reviews (order_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "iiis", $order_id, $user_id, $rating, $comment);
            mysqli_stmt_execute($ins);
            $msg = 'Отзыв успешно добавлен!';
        } else {
            $err = 'Оставить отзыв можно только после изменения статуса заявки администратором.';
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT o.id, o.banquet_date, v.name AS venue_name, pm.name AS payment_name,
                                      s.name AS status_name, r.rating, r.comment
                               FROM orders o
                               JOIN venues v ON v.id = o.venue_id
                               JOIN payment_methods pm ON pm.id = o.payment_method_id
                               JOIN statuses s ON s.id = o.status_id
                               LEFT JOIN reviews r ON r.order_id = o.id
                               WHERE o.user_id = ?
                               ORDER BY o.id DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

include "header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    Вы вошли как: <strong><?= htmlspecialchars($user['fio']) ?></strong> (<?= htmlspecialchars($user['role']) ?>)
    <h1 class="h3 mt-2 mb-0">История моих заявок</h1>
  </div>
  <a href="create_order.php" class="btn btn-primary">Подать новую заявку</a>
</div>

<?php if ($msg != ''): ?>
  <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if ($err != ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<div id="carouselAccount" class="carousel slide banquet-slider rounded overflow-hidden shadow-sm mb-4" data-bs-ride="carousel" data-bs-interval="3000">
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
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselAccount" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Назад</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselAccount" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Вперед</span>
  </button>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th scope="col">Id</th>
        <th scope="col">Помещение</th>
        <th scope="col">Дата банкета</th>
        <th scope="col">Способ оплаты</th>
        <th scope="col">Статус заявки</th>
        <th scope="col">Отзыв</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($orders) == 0): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">У вас пока нет заявок</td>
        </tr>
      <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <th scope="row"><?= $order['id'] ?></th>
            <td><?= htmlspecialchars($order['venue_name']) ?></td>
            <td><?= htmlspecialchars(format_date($order['banquet_date'])) ?></td>
            <td><?= htmlspecialchars($order['payment_name']) ?></td>
            <td>
              <?php
              $badge = 'bg-warning text-dark';
              if ($order['status_name'] == 'Банкет назначен') $badge = 'bg-primary';
              if ($order['status_name'] == 'Банкет завершен') $badge = 'bg-success';
              ?>
              <span class="badge <?= $badge ?>"><?= htmlspecialchars($order['status_name']) ?></span>
            </td>
            <td>
              <?php if (!empty($order['comment'])): ?>
                <div class="small">
                  <strong>Оценка: <?= $order['rating'] ?>/5</strong><br>
                  <?= htmlspecialchars($order['comment']) ?>
                </div>
              <?php elseif ($order['status_name'] != 'Новая'): ?>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal" onclick="setOrderId(<?= $order['id'] ?>)">
                  Оставить отзыв
                </button>
              <?php else: ?>
                <span class="text-muted small">Доступно после смены статуса</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="reviewModalLabel">Ваш отзыв о банкете</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="order_id" id="modalOrderId" value="">
          <div class="mb-3">
            <label for="ratingSelect" class="form-label">Оценка</label>
            <select name="rating" id="ratingSelect" class="form-select">
              <option value="5">5 (Отлично)</option>
              <option value="4">4 (Хорошо)</option>
              <option value="3">3 (Нормально)</option>
              <option value="2">2 (Плохо)</option>
              <option value="1">1 (Очень плохо)</option>
            </select>
          </div>
          <div class="form-floating">
            <textarea class="form-control" name="review_text" placeholder="Оставьте комментарий" id="floatingTextarea" style="height: 100px" required></textarea>
            <label for="floatingTextarea">Комментарий</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
          <button type="submit" name="send_review" class="btn btn-primary">Отправить</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function setOrderId(id) {
    document.getElementById('modalOrderId').value = id;
}
</script>

<?php
include "footer.php";
?>
