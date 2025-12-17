<?php
header('Content-Type: application/json; charset=utf-8');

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
    echo json_encode(['success' => false, 'message' => 'Konexio arazoa']);
    exit;
}

// ==============================
// JS-tik datorren JSON-a jaso
// ==============================
$rawData = file_get_contents("php://input");
$json = json_decode($rawData); // Testua objektu bihurtu (klabeak/balioak erabiltzeko)

$param = $json->param ?? null; // "param" objektua hartu

if (!$param) {
    echo json_encode(['success' => false, 'message' => 'Datuak falta dira']);
    exit;
}

// ==============================
// Erregistroko datuak hartu
// ==============================
$username = $param->erabiltzailea ?? '';
$password = $param->pasahitza ?? '';

// ==============================
// Pasahitza hash-eatu (enkriptatuta gordetzeko)
// ==============================
$hash = password_hash($password, PASSWORD_DEFAULT);

// ==============================
// Erabiltzaile berria DB-an sartu
// ==============================
$sql = "INSERT INTO login (erabiltzailea, pasahitza)
        VALUES (:erabiltzailea, :pasahitza)";
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':erabiltzailea', $username, PDO::PARAM_STR);
$stmt->bindParam(':pasahitza', $hash, PDO::PARAM_STR);

// ==============================
// Kontsulta exekutatu eta erantzun JSON-a bidali
// ==============================
try {
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Erabiltzailea erregistratuta!']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Errorea: ' . $e->getMessage()]);
}
?>
