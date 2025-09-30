<?php
// error_reporting(0);
ini_set('memory_limit', '1024M');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$envPath = realpath(__DIR__ . '/../.env');
if ($envPath && file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . '=' . trim($value));
    }
}
$hostname = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');
$db_handle = mysqli_connect($hostname, $username, $password, $database);
$base = 'admin_dev';

$products = [];
$results = mysqli_query($db_handle, "SELECT * FROM products"); // GROUP BY x_studio_rfrence_pantacom") ;

while($result = mysqli_fetch_array($results)) {

  if(empty($products[$result['slug']])) {
    $products[$result['slug']] = $result['x_studio_rfrence_pantacom'];
  } else if($products[$result['slug']] == $result['x_studio_rfrence_pantacom']){
    continue;
  } else {
    echo 'duplicate : ' . $result['title'] . "\n";
  }
}

echo 'End';
