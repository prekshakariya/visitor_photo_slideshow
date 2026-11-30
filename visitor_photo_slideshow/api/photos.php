<?php
require dirname(__DIR__) . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
try {
    $rows = db()->query("SELECT p.id,p.filename,v.name,p.created_at FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.created_at DESC,p.id DESC LIMIT 200")->fetchAll();
    $out = array_map(fn($r) => [
        'id'=>(int)$r['id'], 'name'=>$r['name'],
        'url'=>'uploads/'.rawurlencode($r['filename']),
        'created_at'=>$r['created_at']
    ], $rows);
    echo json_encode($out, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['error'=>'Unable to load slideshow']);
}
