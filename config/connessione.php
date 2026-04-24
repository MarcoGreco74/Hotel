<?php
if (!defined('ACCESS_ALLOWED')) {
    die('Accesso diretto non consentito');
}

$localConfig = __DIR__ . '/connessione.local.php';

$config = file_exists($localConfig)
    ? require $localConfig
    : [
        'type' => getenv('DB_TYPE') ?: 'mysql',
        'server' => getenv('DB_HOST') ?: 'localhost',
        'port' => getenv('DB_PORT') ?: '3306',
        'db' => getenv('DB_NAME') ?: 'albergo',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
    ];

$type = $config['type'];
$server = $config['server'];
$port = $config['port'];
$db = $config['db'];
$charset = $config['charset'];
$username = $config['username'];
$password = $config['password'];
$dsn = "$type:host=$server;dbname=$db;port=$port;charset=$charset;";
$options = [
	PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
	PDO::ATTR_EMULATE_PREPARES=>false,
];
try{
	$pdo=new PDO($dsn, $username, $password, $options);
}catch(PDOException $e){
	throw new PDOException($e->getMessage(), (int) $e->getCode());
}

?>
