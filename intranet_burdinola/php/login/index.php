<?php
header('Content-Type: application/json; charset=utf-8');

session_start(); // Saioa hasten dugu (persistentzia)

// ==============================
// DB konexioaren datuak
// ==============================
$host    = 'localhost';
$db      = 'burdinola2';
$dbUser  = 'root';
$dbPass  = 'M@ri@DB123$$';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    // Erroreak salbuespen moduan (errazago debug egiteko)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// ==============================
// DB-ra konektatu
// ==============================
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // Konexio arazoa badago, JSON bidez erantzun
    echo json_encode(['success' => false, 'message' => 'Konexio arazoa']);
    exit;
}

// ==============================
// JS-tik datorren JSON-a jaso
// ==============================
// "php://input" -> body barruan datorren informazioa
$rawData = file_get_contents("php://input");
$json = json_decode($rawData); // Jasotako testua objektu bihurtzen dugu (klabeak/balioak erabiltzeko)

$param = $json->param ?? null; // "param" objektua hartu

// Parametroak ez badatoz, errorea
if (!$param) {
    echo json_encode(['success' => false, 'message' => 'Ez dago parametrorik']);
    exit;
}

// ==============================
// Login-eko datuak hartu
// ==============================
$username = $param->erabiltzailea ?? '';
$password = $param->pasahitza ?? '';

// ==============================
// Erabiltzailea DB-an bilatu
// ==============================
$sql = "SELECT * FROM login WHERE erabiltzailea = :erabiltzailea";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':erabiltzailea', $username, PDO::PARAM_STR);
$stmt->execute();

$rowUser = $stmt->fetch(); // Erabiltzailearen erregistroa (baldin badago)

// ==============================
// Pasahitza egiaztatu
// ==============================
// DB-an gordeta dagoen pasahitza hash-a izan behar da (password_hash bidez sortua)
if ($rowUser && password_verify($password, $rowUser['pasahitza'])) {

    // Saio-datuak gorde
    $_SESSION['user']   = $username;
    $_SESSION['userid'] = $rowUser['id'];

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
