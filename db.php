<?php
$db_host = 'localhost';
$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';

try {
  $db = new PDO(
    "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
    $db_user,
    $db_pass,
    array(
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    )
  );
} catch (PDOException $e) {
  error_log("DB Error: " . $e->getMessage());
  die("Database connection failed");
}

function db_query($query) {
  global $db;
  $args = func_get_args();
  array_shift($args);
  $stmt = $db->prepare($query);
  $stmt->execute($args);
  return $stmt->fetchAll();
}

function db_row($query) {
  global $db;
  $args = func_get_args();
  array_shift($args);
  $stmt = $db->prepare($query);
  $stmt->execute($args);
  $row = $stmt->fetch();
  return $row ?: NULL;
}

function db_value($query) {
  global $db;
  $args = func_get_args();
  array_shift($args);
  $stmt = $db->prepare($query);
  $stmt->execute($args);
  $row = $stmt->fetch(PDO::FETCH_NUM);
  return $row[0] ?? FALSE;
}

function db_exec($query) {
  global $db;
  $args = func_get_args();
  array_shift($args);
  $stmt = $db->prepare($query);
  $stmt->execute($args);
  return $stmt->rowCount();
}

function db_insert_id() {
  global $db;
  return $db->lastInsertId();
}
