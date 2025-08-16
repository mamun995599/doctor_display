<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<?php
require_once 'db.php'; // Use shared PDO connection

$sql = "SELECT * FROM doctors ORDER BY id ASC";
$stmt = $pdo->query($sql);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>Doctors List</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .doctor-card img {
      width: 150px; height: 150px;
      object-fit: cover; border-radius: 50%;
      margin-bottom: 10px;
    }
    .doctor-card {
      text-align: center; padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 30px; position: relative;
    }
    .status-icon {
      position: absolute; top: 10px; right: 10px;
      width: 15px; height: 15px; border-radius: 50%; background: #ccc;
    }
    .status-icon.online { background: #4CAF50; }
    .status-msg {
      width: 100%; white-space: nowrap;
      overflow: hidden; box-sizing: border-box;
    }
    .status-msg span {
      display: inline-block; padding-left: 100%;
      animation: scroll-text 10s linear infinite;
    }
    @keyframes scroll-text {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-100%); }
    }
    .switch {
      position: relative; display: inline-block;
      width: 50px; height: 24px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider {
      position: absolute; cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #ccc;
      transition: .4s; border-radius: 24px;
    }
    .slider:before {
      position: absolute; content: "";
      height: 18px; width: 18px;
      left: 3px; bottom: 3px;
      background-color: white;
      transition: .4s; border-radius: 50%;
    }
    input:checked + .slider { background-color: #2196F3; }
    input:checked + .slider:before { transform: translateX(26px); }
    .countdown { font-weight: bold; color: #e91e63; }
  </style>
</head>
<body>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center">
    <h4 class="mb-0">🩺 Doctor Control Panel</h4>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
  <hr>
</div>
<div class="container mt-4">
  <div class="row">
<?php
$count = 0;
foreach ($doctors as $d):
  if ($count % 2 == 0 && $count != 0) echo '</div><div class="row">';
?>
  <div class="col-md-6">
    <div class="card doctor-card" data-id="<?= $d['id'] ?>" data-start-time="<?= $d['start_time'] ?>" data-end-time="<?= $d['end_time'] ?>">
      <div class="status-icon <?= $d['online_status'] ? 'online' : '' ?>" id="status-icon-<?= $d['id'] ?>"></div>

      <img src="<?= htmlspecialchars($d['photo_url']) ?>" alt="" class="mx-auto d-block">
      <h5><?= htmlspecialchars($d['name']) ?></h5>
      <p>
        <?= htmlspecialchars($d['specialty']) ?><br>
        <?= htmlspecialchars($d['degrees']) ?><br>
        <?= htmlspecialchars($d['position']) ?><br>
        <?= htmlspecialchars($d['hospital']) ?>
      </p>
      <p><strong>রোগী দেখার সময়ঃ</strong><br>
        <?= htmlspecialchars($d['visiting_time']) ?>
      </p>

      <div class="form-group">
        <label class="switch">
          <input type="checkbox" class="toggle-status" <?= $d['online_status'] ? 'checked' : '' ?>>
          <span class="slider round"></span>
        </label>
      </div>

      <div class="status-msg">
        <span id="msg-<?= $d['id'] ?>"><?= htmlspecialchars($d['status_message']) ?></span>
      </div>

      <div class="mt-2">
        <input type="text" class="form-control form-control-sm new-message" placeholder="নতুন বার্তা লিখুন..." />
        <button class="btn btn-sm btn-primary mt-1 update-message-btn">Update</button>
        <button class="btn btn-sm btn-danger mt-1 clear-message-btn">Clear</button>
      </div>

      <div class="time-section mt-2" style="display: <?= $d['online_status'] ? 'block' : 'none' ?>">
        <input type="datetime-local" class="form-control form-control-sm set-time" value="<?= $d['end_time'] ? date('Y-m-d\TH:i', strtotime($d['end_time'])) : '' ?>">
        <button class="btn btn-sm btn-success mt-1 set-time-btn">Set</button>
        <div class="countdown mt-1" id="countdown-<?= $d['id'] ?>"></div>
      </div>
    </div>
  </div>
<?php $count++; endforeach; ?>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(function(){
  const countdownTimers = {};

  $('.toggle-status').change(function(){
    let cb = $(this);
    let card = cb.closest('.doctor-card');
    let id = card.data('id');
    let status = cb.is(':checked') ? 1 : 0;

    $.post('update_status.php', { id, status }, function(){
      $('#status-icon-' + id).toggleClass('online', status === 1);
      card.find('.time-section').toggle(status === 1);
      if (status === 0) {
        clearInterval(countdownTimers[id]);
        $('#countdown-' + id).text('');
      }
    }, 'json');
  });

  $('.update-message-btn').click(function(){
    let card = $(this).closest('.doctor-card');
    let id = card.data('id');
    let newMsg = card.find('.new-message').val().trim();
    if (!newMsg) return alert("বার্তা লিখুন");
    $.post('update_message.php', { id, message: newMsg }, function(res){
      if (res.success) {
        $('#msg-' + id).text(newMsg);
        card.find('.new-message').val('');
      } else {
        alert("Update failed.");
      }
    }, 'json');
  });

  $('.clear-message-btn').click(function(){
    let card = $(this).closest('.doctor-card');
    let id = card.data('id');
    $.post('update_message.php', { id, message: '' }, function(res){
      if (res.success) $('#msg-' + id).text('');
    }, 'json');
  });

  $('.set-time-btn').click(function(){
    let card = $(this).closest('.doctor-card');
    let id = card.data('id');
    let endTime = card.find('.set-time').val();
    if (!endTime) return alert("সময় নির্বাচন করুন");

    $.post('set_end_time.php', { id, end_time: endTime }, function(res){
      if (res.success) {
        $.get('get_times.php', { id }, function(data){
          if (data.success) {
            startCountdown(id, data.start_time, endTime);
          }
        }, 'json');
      }
    }, 'json');
  });

  function startCountdown(id, start, end) {
    clearInterval(countdownTimers[id]);
    const now = new Date();
    const endDate = new Date(end);
    const diff = endDate - now;

    if (diff <= 0) {
      $('#countdown-' + id).text('✅ Time expired');
      return;
    }

    countdownTimers[id] = setInterval(() => {
      const now = new Date();
      const remaining = endDate - now;
      if (remaining <= 0) {
        $('#countdown-' + id).text('✅ Time expired');
        clearInterval(countdownTimers[id]);
        return;
      }
      const h = Math.floor(remaining / 3600000);
      const m = Math.floor((remaining % 3600000) / 60000);
      const s = Math.floor((remaining % 60000) / 1000);
      $('#countdown-' + id).text(`⏳ Remaining: ${h}h ${m}m ${s}s`);
    }, 1000);
  }

  // Auto-start countdown on page load if applicable
  $('.doctor-card').each(function () {
    let card = $(this);
    let id = card.data('id');
    let status = card.find('.toggle-status').is(':checked');
    let startTime = card.data('start-time');
    let endTime = card.data('end-time');

    if (status && startTime && endTime) {
      startCountdown(id, startTime, endTime);
    }
  });
});
</script>
</body>
</html>