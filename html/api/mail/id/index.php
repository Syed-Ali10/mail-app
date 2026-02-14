<?php
require '../../../vendor/autoload.php';

use Application\Mail;
use Application\Page;

$uri = $_SERVER['REQUEST_URI'];
$parts = explode('/', trim($uri, '/'));
$id = (int)end($parts);

if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid ID"]);
    exit;
}

$dsn = "pgsql:host=" . getenv('DB_PROD_HOST') . ";dbname=" . getenv('DB_PROD_NAME');
try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$mail = new Mail($pdo);
$page = new Page();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $item = $mail->getMail($id);
        if ($item) {
            $page->item($item);
        } else {
            $page->notFound();
        }
        break;
        
    case 'PUT':
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);
        
        if (!isset($data['subject']) || !isset($data['body'])) {
            $page->badRequest();
            break;
        }
        
        $result = $mail->updateMail($id, $data['subject'], $data['body']);
        if ($result) {
            $page->item($mail->getMail($id));
        } else {
            $page->notFound();
        }
        break;
        
    case 'DELETE':
        $result = $mail->deleteMail($id);
        if ($result) {
            http_response_code(204);
        } else {
            $page->notFound();
        }
        break;
        
    default:
        $page->badRequest();
}
