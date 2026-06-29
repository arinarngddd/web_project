<?php
require_once ROOT_DIR . '/db.php';

function conf($key) {
  global $conf;
  return isset($conf[$key]) ? $conf[$key] : FALSE;
}

function init($request = array(), $urlconf = array()) {
  $response = array();
  $template = 'page';
  $c = array();

  $q = isset($request['url']) ? $request['url'] : '';
  $method = isset($request['method']) ? strtolower($request['method']) : 'get';

  foreach ($urlconf as $url => $r) {
    $matches = array();
    if ($url == '' || $url[0] != '/') {
      if ($url != $q) continue;
    } else {
      if (!preg_match_all($url, $q, $matches)) continue;
    }

    if (isset($r['auth'])) {
      $auth_file = ROOT_DIR . '/' . $r['auth'] . '.php';
      require_once($auth_file);
      $auth = auth($request, $r);
      if ($auth) return $auth;
    }

    if (isset($r['tpl'])) {
      $template = $r['tpl'];
    }

    if (!isset($r['module'])) continue;

    $module_file = ROOT_DIR . '/' . $r['module'] . '.php';
    require_once($module_file);

    $func = sprintf('%s_%s', $r['module'], $method);
    if (!function_exists($func)) continue;

    $params = array('request' => $request);
    array_shift($matches);
    foreach ($matches as $key => $match) {
      $params[$key] = $match[0];
    }

    if ($result = call_user_func_array($func, $params)) {
      if (is_array($result) && isset($result['headers'])) {
        $response = array_merge($response, $result);
        if (!empty($response['headers'])) return $response;
      } else {
        $c['#content'][$r['module']] = $result;
      }
    }
  }

  if (!empty($c)) {
    $c['#request'] = $request;
    $response['entity'] = theme($template, $c);
  } else {
    $response = not_found();
  }

  $response['headers']['Content-Type'] = 'text/html; charset=' . conf('charset');
  return $response;
}

function theme($t, $c = array()) {
  $template = conf('theme') . '/' . str_replace('/', '_', $t) . '.tpl.php';
  if (!file_exists($template)) {
    return implode('', $c);
  }
  ob_start();
  include $template;
  $contents = ob_get_contents();
  ob_end_clean();
  return $contents;
}

function url($addr = '', $params = array()) {
  global $conf;
  if ($addr == '' && isset($_GET['q'])) {
    $addr = strip_tags($_GET['q']);
  }
  $clean = conf('clean_urls');
  $r = $clean ? '/' : '?q=';
  $r .= strip_tags($addr);
  if (count($params) > 0) {
    $r .= $clean ? '?' : '&';
    $r .= implode('&', $params);
  }
  return $r;
}

function redirect($l = NULL) {
  if (is_null($l)) {
    $location = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
  } else {
    $location = 'http://' . $_SERVER['HTTP_HOST'] . conf('basedir') . url($l);
  }
  return array('headers' => array('Location' => $location));
}

function access_denied() {
  return array(
    'headers' => array('HTTP/1.1 403 Forbidden'),
    'entity' => theme('403'),
  );
}

function not_found() {
  return array(
    'headers' => array('HTTP/1.1 404 Not Found'),
    'entity' => theme('404'),
  );
}

function unauthorized() {
  return array(
    'headers' => array('HTTP/1.0 401 Unauthorized'),
    'entity' => theme('401'),
  );
}

function sanitize($input) {
  if (is_array($input)) {
    foreach ($input as $key => $value) {
      $input[$key] = sanitize($value);
    }
    return $input;
  }
  return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_verify($token) {
  return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_field() {
  return '<input type="hidden" name="_token" value="' . sanitize(csrf_token()) . '">';
}
