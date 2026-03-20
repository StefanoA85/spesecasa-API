<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['file'])) {
        // Verifica che sia un solo file
        if (is_array($_FILES['file']['name'])) {
            $response['RC'] = '0002';
            $response['DesRC'] = 'Solo un file alla volta';
            $response['NomeFile'] = "";
        } else {
            $file = $_FILES['file'];
            $uploadDir = 'Uploads/';

        // Assicurati che la directory esista
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . basename($file['name']);

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $response['RC'] = '0000';
                $response['DesRC'] = 'File Uploadato Correttamente';
                $response['NomeFile'] = $destination;
            } else {
                $response['RC'] = '0001';
                $response['DesRC'] = 'Upload Fallito';
                $response['NomeFile'] = "";
            }
        }
    } else {
        $response['RC'] = '0001';
        $response['DesRC'] = 'Upload Fallito';
        $response['NomeFile'] = "";
    }
} else {
    $response['RC'] = '0001';
    $response['DesRC'] = 'Upload Fallito';
    $response['NomeFile'] = "";
}

$data = [
    'dati' => [$response]
];

echo json_encode($data);