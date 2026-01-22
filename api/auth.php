// api/auth.php (middleware simples)
<?php
session_start();
function require_admin(){
  if(!isset($_SESSION['uid'])){ http_response_code(401); exit(json_encode(['ok'=>false,'error'=>'unauthorized'])); }
}
