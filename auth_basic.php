<?php
function auth(&$request, $r) {
  $users = array(
    'admin' => '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  );

  if (empty($user) && !empty($_SERVER['PHP_AUTH_USER'])) {
    $login = $_SERVER['PHP_AUTH_USER'];
    $pass = $_SERVER['PHP_AUTH_PW'];

    if (isset($users[$login]) && password_verify($pass, $users[$login])) {
      $user = array(
        'login' => $login,
        'role' => 'admin',
      );
      $request['user'] = $user;
      return FALSE;
    }
  }

  unset($user);
  return array(
    'headers' => array(
      sprintf('WWW-Authenticate: Basic realm="%s"', conf('sitename')),
      'HTTP/1.0 401 Unauthorized'
    ),
    'entity' => theme('401', $request),
  );
}
