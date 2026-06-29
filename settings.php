<?php
$conf = array(
  'sitename' => 'Drupal-Coder',
  'theme' => ROOT_DIR . '/theme',
  'charset' => 'UTF-8',
  'clean_urls' => TRUE,
  'display_errors' => 0,
  'date_format' => 'd.m.Y',
  'date_format_2' => 'd.m.Y H:i',
  'basedir' => '/',
  'admin_mail' => 'info@drupal-coder.ru',
  'phone' => '8 800 222-26-73',
);

$urlconf = array(
  '' => array('module' => 'front'),
  '/^admin$/' => array('module' => 'admin', 'auth' => 'auth_basic'),
  '/^admin\/([0-9]+)$/' => array('module' => 'admin', 'auth' => 'auth_basic'),
  '/^contact$/' => array('module' => 'contact'),
);

header('Cache-Control: no-cache, must-revalidate');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Content-Type: text/html; charset=' . $conf['charset']);
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
