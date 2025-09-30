<?php
date_default_timezone_set('Asia/Bangkok');

$dayEng = date('l'); 
$hour = (int)date('G'); 
$timeStr = date('H:i:s');

$colors = [
    'Monday'    => '#FFF3E0',
    'Tuesday'   => '#FFEBEE', 
    'Wednesday' => '#FFFDE7', 
    'Thursday'  => '#E8F5E9', 
    'Friday'    => '#E3F2FD', 
    'Saturday'  => '#F3E5F5', 
    'Sunday'    => '#FBE9E7', 
];

$thaiDays = [
    'Monday'    => 'วันจันทร์',
    'Tuesday'   => 'วันอังคาร',
    'Wednesday' => 'วันพุธ',
    'Thursday'  => 'วันพฤหัสบดี',
    'Friday'    => 'วันศุกร์',
    'Saturday'  => 'วันเสาร์',
    'Sunday'    => 'วันอาทิตย์',
];

$bgColor = isset($colors[$dayEng]) ? $colors[$dayEng] : '#FFFFFF';

if ($hour >= 5 && $hour < 11) {
    $greeting = 'Good morning';
} elseif ($hour >= 11 && $hour < 13) {
    $greeting = 'Good afternoon';
} else { 
    $greeting = 'Good evening';
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SayHi</title>
  <style>
    :root {
      --bg: <?= $bgColor ?>;
    }
    html,body{
      height:100%;
      margin:0;
    }
    body{
      background: var(--bg);
      font-family: "M+ 1p", "Segoe UI", Arial, Helvetica, sans-serif;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:#222;
      padding:20px;
    }
    .card{
      background: rgba(255,255,255,0.6);
      backdrop-filter: blur(6px);
      border-radius:16px;
      padding:28px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      max-width:480px;
      width:100%;
      border: 2px solid #000000;
    }
    h1{
      margin:0 0 10px;
      font-size:2rem;
      letter-spacing:0.4px;
    }
    p.sub{
      margin:6px 0 0;
      color:#444;
    }
    .meta{
      margin-top:14px;
      font-size:0.95rem;
      color:#333;
      opacity:0.9;
    }
    footer{
      margin-top:16px;
      font-size:0.85rem;
      color:#555;
      opacity:0.9;
    }
  </style>
</head>
<body>
  <div class="card" role="main" aria-live="polite">
    <h1><?= htmlspecialchars($greeting) ?></h1>
    <p class="sub"><?= strtoupper($dayEng) ?> - <strong><?= htmlspecialchars($thaiDays[$dayEng] ?? $dayEng) ?></strong></p>
    <div class="meta">time :<strong><?= htmlspecialchars($timeStr) ?></strong> ,BKK </div>
  </div>
</body>
</html>
