<?php
require_once "db.php";

if (!isset($_SESSION['cur_user']) || $_SESSION['cur_user']['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

$admin = $_SESSION['cur_user'];

// Обновление статуса заявки
if (isset($_POST['update_status'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status_id = (int)($_POST['status_id'] ?? 0);

    if ($order_id > 0 && $status_id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status_id = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $status_id, $order_id);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast_msg'] = "Статус заявки #" . $order_id . " обновлен!";
    }
    header('Location: adminpanel.php?' . ($_SERVER['QUERY_STRING'] ?? ''));
    exit;
}

$toast_msg = '';
if (isset($_SESSION['toast_msg'])) {
    $toast_msg = $_SESSION['toast_msg'];
    unset($_SESSION['toast_msg']);
}

// Справочники для фильтров
$statuses_list = [];
$res_st = mysqli_query($conn, "SELECT * FROM statuses ORDER BY id");
while ($row = mysqli_fetch_assoc($res_st)) {
    $statuses_list[] = $row;
}

$venues_list = [];
$res_vn = mysqli_query($conn, "SELECT * FROM venues ORDER BY id");
while ($row = mysqli_fetch_assoc($res_vn)) {
    $venues_list[] = $row;
}

// Фильтры, сортировка, пагинация
$filter_status = (int)($_GET['status_id'] ?? 0);
$filter_venue = (int)($_GET['venue_id'] ?? 0);
$search = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'id_desc';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 5;

$where = "WHERE 1=1";
if ($filter_status > 0) {
    $where .= " AND o.status_id = " . $filter_status;
}
if ($filter_venue > 0) {
    $where .= " AND o.venue_id = " . $filter_venue;
}
if ($search != '') {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $where .= " AND (u.fio LIKE '%$safe_search%' OR u.login LIKE '%$safe_search%' OR u.phone LIKE '%$safe_search%')";
}

$order_by = "o.id DESC";
if ($sort == 'id_asc') $order_by = "o.id ASC";
if ($sort == 'date_asc') $order_by = "o.banquet_date ASC";
if ($sort == 'date_desc') $order_by = "o.banquet_date DESC";
if ($sort == 'status_asc') $order_by = "o.status_id ASC";

$count_res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM orders o JOIN users u ON u.id = o.user_id $where");
$total_rows = (int)mysqli_fetch_assoc($count_res)['cnt'];
$total_pages = max(1, ceil($total_rows / $limit));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $limit;

$sql = "SELECT o.id, o.banquet_date, o.status_id,
               u.fio, u.phone, u.email,
               v.name AS venue_name,
               pm.name AS payment_name,
               s.name AS status_name,
               r.rating, r.comment
        FROM orders o
        JOIN users u ON u.id = o.user_id
        JOIN venues v ON v.id = o.venue_id
        JOIN payment_methods pm ON pm.id = o.payment_method_id
        JOIN statuses s ON s.id = o.status_id
        LEFT JOIN reviews r ON r.order_id = o.id
        $where
        ORDER BY $order_by
        LIMIT $limit OFFSET $offset";
$orders = mysqli_query($conn, $sql);

include "header.php";
?>

<div class="mb-3">
  Вы вошли как: <strong><?= htmlspecialchars($admin['fio']) ?></strong> (<?= htmlspecialchars($admin['login']) ?>)
  <h1 class="h3 mt-2">Панель администратора</h1>
</div>

<form method="get" class="row g-2 mb-4">
  <div class="col-12 col-md-3">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="Поиск по ФИО, логину, телефону" value="<?= htmlspecialchars($search) ?>">
  </div>
  <div class="col-6 col-md-2">
    <select name="status_id" class="form-select form-select-sm">
      <option value="0">Все статусы</option>
      <?php foreach ($statuses_list as $st): ?>
        <option value="<?= $st['id'] ?>" <?= $filter_status == $st['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($st['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-6 col-md-2">
    <select name="venue_id" class="form-select form-select-sm">
      <option value="0">Все помещения</option>
      <?php foreach ($venues_list as $vn): ?>
        <option value="<?= $vn['id'] ?>" <?= $filter_venue == $vn['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($vn['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12 col-md-3">
    <select name="sort" class="form-select form-select-sm">
      <option value="id_desc" <?= $sort == 'id_desc' ? 'selected' : '' ?>>Сначала новые</option>
      <option value="id_asc" <?= $sort == 'id_asc' ? 'selected' : '' ?>>Сначала старые</option>
      <option value="date_asc" <?= $sort == 'date_asc' ? 'selected' : '' ?>>Дата банкета (по возрастанию)</option>
      <option value="date_desc" <?= $sort == 'date_desc' ? 'selected' : '' ?>>Дата банкета (по убыванию)</option>
      <option value="status_asc" <?= $sort == 'status_asc' ? 'selected' : '' ?>>По статусу</option>
    </select>
  </div>
  <div class="col-12 col-md-2 d-flex gap-1">
    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Найти</button>
    <a href="adminpanel.php" class="btn btn-outline-secondary btn-sm">Сброс</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>Id</th>
        <th>Клиент</th>
        <th>Помещение</th>
        <th>Дата банкета</th>
        <th>Оплата</th>
        <th>Статус</th>
        <th>Отзыв</th>
        <th>Изменить статус</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($orders) == 0): ?>
        <tr>
          <td colspan="8" class="text-center text-muted py-4">Заявки не найдены</td>
        </tr>
      <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <th scope="row"><?= $order['id'] ?></th>
            <td>
              <div><?= htmlspecialchars($order['fio']) ?></div>
              <div class="small text-muted"><?= htmlspecialchars($order['phone']) ?></div>
            </td>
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
            <td class="small">
              <?php if (!empty($order['comment'])): ?>
                <strong><?= $order['rating'] ?>/5:</strong> <?= htmlspecialchars($order['comment']) ?>
              <?php else: ?>
                <span class="text-muted">Нет</span>
              <?php endif; ?>
            </td>
            <td>
              <form method="post" class="d-flex gap-1">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="status_id" class="form-select form-select-sm">
                  <?php foreach ($statuses_list as $st): ?>
                    <option value="<?= $st['id'] ?>" <?= $order['status_id'] == $st['id'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($st['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" name="update_status" class="btn btn-primary btn-sm">ОК</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php if ($total_pages > 1): ?>
  <nav class="mt-3">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <?php
        $link = "adminpanel.php?page=$i&status_id=$filter_status&venue_id=$filter_venue&sort=$sort&q=" . urlencode($search);
        ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= $link ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
<?php endif; ?>

<?php if ($toast_msg != ''): ?>
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast text-bg-success border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body">
          <?= htmlspecialchars($toast_msg) ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Закрыть"></button>
      </div>
    </div>
  </div>
  <script>
    window.addEventListener('DOMContentLoaded', function () {
      var toastEl = document.getElementById('liveToast');
      var toast = new bootstrap.Toast(toastEl);
      toast.show();
    });
  </script>
<?php endif; ?>

<?php
include "footer.php";
?>
