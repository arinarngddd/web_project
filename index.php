<?php
session_start();
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
define('ROOT_DIR', __DIR__);
require_once ROOT_DIR . '/settings.php';
require_once ROOT_DIR . '/init.php';
$request = array(
  'url' => isset($_GET['q']) ? $_GET['q'] : '',
  'method' => $_SERVER['REQUEST_METHOD'],
  'get' => !empty($_GET) ? $_GET : array(),
  'post' => !empty($_POST) ? $_POST : array(),
  'Content-Type' => 'text/html',
);
$response = init($request, $urlconf);
if (!empty($response['headers'])) {
  foreach ($response['headers'] as $key => $value) {
    if (is_string($key)) { header(sprintf('%s: %s', $key, $value)); }
    else { header($value); }
  }
}
if (!empty($response['entity'])) { print($response['entity']); }
