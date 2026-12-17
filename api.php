<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
header('Content-Type: application/json');

function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }

try {
    require 'db.php';
    $action = $_GET['action'] ?? '';
    $in = json_decode(file_get_contents('php://input'), true) ?? [];

    if ($action === 'list') {
        out([
            'products' => $conn->query('SELECT * FROM products ORDER BY id')->fetch_all(MYSQLI_ASSOC),
            'settings' => $conn->query('SELECT * FROM settings WHERE id=1')->fetch_assoc(),
            'admin'    => isset($_SESSION['admin'])
        ]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'Use POST'], 405);

    if ($action === 'login') {
        $stmt = $conn->prepare('SELECT password FROM admins WHERE username=?');
        $stmt->bind_param('s', $in['username']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if (!$row || !password_verify($in['password'] ?? '', $row['password'])) out(['error' => 'Wrong username or password'], 401);
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        out(['ok' => true]);
    }

    if (empty($_SESSION['admin'])) out(['error' => 'Please log in again'], 401);

    if ($action === 'logout') { session_destroy(); out(['ok' => true]); }

    if ($action === 'save') {   // creates a row without id, updates a row with id
        $name = trim($in['name'] ?? '');
        $price = $in['price'] ?? '';
        $stock = $in['stock'] ?? '';
        if ($name === '' || !is_numeric($price) || $price < 0 || !ctype_digit((string)$stock))
            out(['error' => 'Enter a name, a valid price and a whole-number stock'], 422);
        $icon = trim($in['icon'] ?? '') ?: '✏️';
        $cat = trim($in['category'] ?? '') ?: 'General';
        $id = (int)($in['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('UPDATE products SET icon=?,name=?,category=?,price=?,stock=? WHERE id=?');
            $stmt->bind_param('sssdii', $icon, $name, $cat, $price, $stock, $id);
        } else {
            $stmt = $conn->prepare('INSERT INTO products (icon,name,category,price,stock) VALUES (?,?,?,?,?)');
            $stmt->bind_param('sssdi', $icon, $name, $cat, $price, $stock);
        }
        $stmt->execute();
        out(['id' => $id ?: $conn->insert_id]);
    }

    if ($action === 'delete') {
        $id = (int)($in['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM products WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        out(['ok' => true]);
    }

    if ($action === 'settings') {
        $stmt = $conn->prepare('UPDATE settings SET title=?, tagline=? WHERE id=1');
        $stmt->bind_param('ss', $in['title'], $in['tagline']);
        $stmt->execute();
        out(['ok' => true]);
    }
    out(['error' => 'Unknown action'], 404);
} catch (Exception $e) {
    out(['error' => 'Server error. Check that MySQL is running and database.sql is imported.'], 500);
}
