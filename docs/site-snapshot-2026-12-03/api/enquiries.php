<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

session_start();
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? '';
$id     = $_GET['id']     ?? '';
$method = $_SERVER['REQUEST_METHOD'];

function isAdmin() {
    return !empty($_SESSION['admin_logged_in']);
}

function requireAdmin() {
    if (!isAdmin()) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }
}

// ── Save new enquiry (public) ──
if ($method === 'POST' && $action === 'save') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    $uid     = uniqid('enq_', true);
    $type    = $body['type']    ?? 'form';
    $name    = trim($body['name']    ?? '');
    $email   = trim($body['email']   ?? '');
    $phone   = trim($body['phone']   ?? '');
    $service = trim($body['service'] ?? '');
    $message = trim($body['message'] ?? '');
    $source  = trim($body['source']  ?? '');
    $page    = trim($body['page']    ?? '');
    $budget  = trim($body['budget']  ?? '');
    $date    = trim($body['date']    ?? $body['weddingDate'] ?? '');
    $venue   = trim($body['venue']   ?? '');

    $db   = getDB();
    $stmt = $db->prepare("INSERT INTO enquiries (id,type,name,email,phone,service,message,source,page,budget,event_date,venue,is_read) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,0)");
    $stmt->bind_param('ssssssssssss', $uid, $type, $name, $email, $phone, $service, $message, $source, $page, $budget, $date, $venue);
    $stmt->execute();
    $stmt->close();
    $db->close();

    // 2026-12-03: email the studio about every website form enquiry (calls/WhatsApp clicks are only logged)
    if ($type === 'form') {
        $clean = function ($s, $max = 2000) { return mb_substr(str_replace(["\r", "\0"], '', (string)$s), 0, $max); };
        $oneLine = function ($s) { return trim(preg_replace('/[\r\n\t]+/', ' ', (string)$s)); };
        $who  = $oneLine($clean($name, 80)) ?: 'Someone';
        $subj = 'New website enquiry: ' . $who . ($service !== '' ? ' - ' . $oneLine($clean($service, 80)) : '');
        $lines = [
            'Name'    => $name,
            'Phone'   => $phone,
            'Email'   => $email,
            'Service' => $service,
            'Date'    => $date,
            'Venue'   => $venue,
            'Budget'  => $budget,
            'Page'    => $page,
            'Source'  => $source,
        ];
        $text = "A new enquiry came in from 35framesphotography.com.\n\n";
        foreach ($lines as $k => $v) { if ($v !== '') $text .= str_pad($k . ':', 9) . $oneLine($clean($v, 300)) . "\n"; }
        if ($message !== '') $text .= "\nMessage:\n" . $clean($message) . "\n";
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 10) $digits = '91' . $digits;
        if (strlen($digits) >= 11) $text .= "\nWhatsApp them: https://wa.me/" . $digits . "\n";
        $text .= "\nAll enquiries: https://35framesphotography.com/admin/ (Enquiries)\nRef: " . $uid . "\n";

        $headers  = "From: 35 Frames Website <noreply@35framesphotography.com>\r\n";
        $safeMail = filter_var($oneLine($email), FILTER_VALIDATE_EMAIL);
        if ($safeMail) $headers .= "Reply-To: " . $safeMail . "\r\n";
        $headers .= "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n";
        $encSubj = '=?UTF-8?B?' . base64_encode($subj) . '?=';
        @mail('35framesphotography@gmail.com', $encSubj, $text, $headers, '-fnoreply@35framesphotography.com');
    }

    echo json_encode(['success' => true, 'id' => $uid]);
    exit;
}

// ── List enquiries (admin only) ──
if ($method === 'GET' && $action === 'list') {
    requireAdmin();
    $db   = getDB();
    $res  = $db->query("SELECT * FROM enquiries ORDER BY created_at DESC");
    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $r['is_read'] = (bool)$r['is_read'];
        $rows[] = $r;
    }
    $db->close();
    echo json_encode($rows);
    exit;
}

// ── Stats (admin only) ──
if ($method === 'GET' && $action === 'stats') {
    requireAdmin();
    $db = getDB();
    $unread = $db->query("SELECT COUNT(*) FROM enquiries WHERE is_read=0")->fetch_row()[0];
    $calls  = $db->query("SELECT COUNT(*) FROM enquiries WHERE type='call'")->fetch_row()[0];
    $wa     = $db->query("SELECT COUNT(*) FROM enquiries WHERE type='whatsapp'")->fetch_row()[0];
    $forms  = $db->query("SELECT COUNT(*) FROM enquiries WHERE type='form'")->fetch_row()[0];
    $db->close();
    echo json_encode(['unread'=>(int)$unread,'calls'=>(int)$calls,'whatsapp'=>(int)$wa,'forms'=>(int)$forms]);
    exit;
}

// ── Mark as read (admin only) ──
if ($method === 'POST' && $action === 'read' && $id) {
    requireAdmin();
    $db   = getDB();
    $stmt = $db->prepare("UPDATE enquiries SET is_read=1 WHERE id=?");
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
    exit;
}

// ── Delete single (admin only) ──
if ($method === 'POST' && $action === 'delete' && $id) {
    requireAdmin();
    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM enquiries WHERE id=?");
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
    exit;
}

// ── Mark all read (admin only) ──
if ($method === 'POST' && $action === 'read_all') {
    requireAdmin();
    $db = getDB();
    $db->query("UPDATE enquiries SET is_read=1");
    $db->close();
    echo json_encode(['success' => true]);
    exit;
}

// ── Delete all (admin only) ──
if ($method === 'POST' && $action === 'delete_all') {
    requireAdmin();
    $db = getDB();
    $db->query("DELETE FROM enquiries");
    $db->close();
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unknown action']);
