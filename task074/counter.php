<?php
session_start();
// header('Content-Type: application/json');

$counter = $_SESSION['counter'] ?? 0;


if (!is_int($counter) || $counter < 0) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'data'    => null,
        'error'   => 'Invalid counter in session.',
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $counter = 0;              // self-heal: сбрасываем
    $_SESSION['counter'] = 0;  // и живём дальше
    exit;
}

if ($counter === 0) {
  $_SESSION['counter'] = ++$counter;
  echo json_encode([
      'success' => true,
      'data'    => "Привет, новичок! Это визит №{$counter}",
      'error'   => null,
  ], JSON_UNESCAPED_UNICODE);

} elseif ($counter > 0) {
  $_SESSION['counter'] = ++$counter;
  echo json_encode([
      'success' => true,
      'data'    => "С возвращением! Это визит №{$counter}",
      'error'   => null,
  ], JSON_UNESCAPED_UNICODE);
}


// session_destroy();