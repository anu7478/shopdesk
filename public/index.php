<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Asia/Kolkata');

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/repo.php';

$page = $_GET['page'] ?? 'dashboard';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost) {
    verify_csrf();
}

switch ($page) {
    case 'login':
        $error = null;
        if ($isPost) {
            $s = db()->prepare('SELECT * FROM users WHERE email=?');
            $s->execute([trim($_POST['email'] ?? '')]);
            $u = $s->fetch();
            if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
                redirect('dashboard');
            }
            $error = 'Wrong email or password.';
        }
        require __DIR__ . '/../views/login.php';
        break;

    case 'logout':
        session_destroy();
        redirect('login');

    case 'dashboard':
        require_login();
        render('dashboard', ['s' => dashboard_stats()]);
        break;

    case 'products':
        require_login();
        if ($isPost) {
            save_product($_POST, isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null);
            flash('Product saved.');
            redirect('products');
        }
        render('products', [
            'products' => all_products($_GET['q'] ?? ''),
            'categories' => categories(),
            'edit' => isset($_GET['edit']) ? (array_values(array_filter(all_products(), fn($p) => $p['id'] == $_GET['edit']))[0] ?? null) : null,
        ]);
        break;

    case 'pos':
        require_login();
        $error = null;
        if ($isPost) {
            try {
                $id = create_invoice($_POST['customer'] ?? '', $_POST['phone'] ?? '', $_POST['method'] ?? 'cash', $_POST['qty'] ?? []);
                flash('Bill created.');
                redirect('invoice', ['id' => $id]);
            } catch (RuntimeException $ex) {
                $error = $ex->getMessage();
            }
        }
        render('pos', ['products' => all_products(), 'error' => $error]);
        break;

    case 'invoices':
        require_login();
        render('invoices', ['invoices' => invoices()]);
        break;

    case 'invoice':
        require_login();
        $inv = invoice((int) ($_GET['id'] ?? 0));
        if (!$inv) {
            http_response_code(404);
            exit('Invoice not found');
        }
        render('invoice', ['inv' => $inv]);
        break;

    default:
        http_response_code(404);
        echo 'Page not found';
}
