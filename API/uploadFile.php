<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/Config/API_Config_obj.php';
require_once __DIR__ . '/Model/utente.php';

function inviaRispostaUpload(string $rc, string $descrizione, string $nomeFile = ''): void
{
    echo json_encode([
        'dati' => [[
            'RC' => $rc,
            'DesRC' => $descrizione,
            'NomeFile' => $nomeFile
        ]]
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    inviaRispostaUpload('0001', 'Upload Fallito');
    exit;
}

$apiConfig = new API_Config();

if ((int) $apiConfig->Debug !== 1) {
    $token = $_POST['Token'] ?? '';

    if (!is_string($token) || $token === '') {
        inviaRispostaUpload('0003', 'Token non valido');
        exit;
    }

    $utente = new utente();
    if (!$utente->ready() || !$utente->tokenValido($token)) {
        inviaRispostaUpload('0003', 'Token non valido');
        exit;
    }
}

if (!isset($_FILES['file']) || is_array($_FILES['file']['name'])) {
    if (isset($_FILES['file']) && is_array($_FILES['file']['name'])) {
        inviaRispostaUpload('0002', 'Solo un file alla volta');
    } else {
        inviaRispostaUpload('0001', 'Upload Fallito');
    }
    exit;
}

$file = $_FILES['file'];

if (!isset($file['error'], $file['tmp_name'], $file['name'])
    || $file['error'] !== UPLOAD_ERR_OK
    || !is_uploaded_file($file['tmp_name'])
) {
    inviaRispostaUpload('0001', 'Upload Fallito');
    exit;
}

$estensione = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($estensione !== 'csv') {
    inviaRispostaUpload('0004', 'Formato file non valido');
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);
$mimeCsvConsentiti = [
    'text/plain',
    'text/csv',
    'application/csv',
    'application/vnd.ms-excel',
    'application/octet-stream'
];

if (!is_string($mimeType) || !in_array($mimeType, $mimeCsvConsentiti, true)) {
    inviaRispostaUpload('0004', 'Formato file non valido');
    exit;
}

$uploadDir = __DIR__ . '/Uploads/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
    inviaRispostaUpload('0001', 'Upload Fallito');
    exit;
}

$nomeBase = pathinfo($file['name'], PATHINFO_FILENAME);
$nomeBase = preg_replace('/[^A-Za-z0-9._-]+/', '_', $nomeBase);
$nomeBase = trim((string) $nomeBase, '._');
if ($nomeBase === '') {
    $nomeBase = 'file';
}

$nomeUnivoco = $nomeBase . '_' . bin2hex(random_bytes(8)) . '.csv';
$destination = $uploadDir . $nomeUnivoco;

if (move_uploaded_file($file['tmp_name'], $destination)) {
    inviaRispostaUpload('0000', 'File Uploadato Correttamente', 'Uploads/' . $nomeUnivoco);
} else {
    inviaRispostaUpload('0001', 'Upload Fallito');
}