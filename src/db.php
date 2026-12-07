<?php
declare(strict_types=1);

/**
 * Database bootstrap: SQLite via PDO, so the app runs with zero setup.
 * Swap the DSN for MySQL in production: mysql:host=...;dbname=shopdesk
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $path = __DIR__ . '/../data/shopdesk.sqlite';
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0775, true);
    }
    $fresh = !file_exists($path);
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    if ($fresh) {
        migrate($pdo);
        seed($pdo);
    }
    return $pdo;
}

function migrate(PDO $pdo): void
{
    $pdo->exec(<<<SQL
    CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'staff'
    );
    CREATE TABLE categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE
    );
    CREATE TABLE products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id INTEGER REFERENCES categories(id),
        name TEXT NOT NULL,
        sku TEXT NOT NULL UNIQUE,
        unit TEXT NOT NULL DEFAULT 'kg',
        price REAL NOT NULL,
        cost REAL NOT NULL,
        stock REAL NOT NULL DEFAULT 0,
        reorder_level REAL NOT NULL DEFAULT 5
    );
    CREATE TABLE invoices (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        number TEXT NOT NULL UNIQUE,
        customer TEXT,
        phone TEXT,
        subtotal REAL NOT NULL,
        tax REAL NOT NULL,
        total REAL NOT NULL,
        payment_method TEXT NOT NULL DEFAULT 'cash',
        created_at TEXT NOT NULL
    );
    CREATE TABLE invoice_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        invoice_id INTEGER NOT NULL REFERENCES invoices(id) ON DELETE CASCADE,
        product_id INTEGER NOT NULL REFERENCES products(id),
        qty REAL NOT NULL,
        price REAL NOT NULL,
        line_total REAL NOT NULL
    );
    SQL);
}

function seed(PDO $pdo): void
{
    $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)')
        ->execute(['Demo Admin', 'admin@shopdesk.test', password_hash('demo1234', PASSWORD_DEFAULT), 'admin']);

    $cats = ['Vegetables', 'Fruits', 'Dairy', 'Grocery'];
    foreach ($cats as $c) {
        $pdo->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$c]);
    }
    $products = [
        // cat, name, sku, unit, price, cost, stock, reorder
        [1, 'Tomato', 'VEG-001', 'kg', 40, 28, 52, 10],
        [1, 'Potato', 'VEG-002', 'kg', 30, 20, 120, 20],
        [1, 'Onion', 'VEG-003', 'kg', 45, 32, 8, 15],
        [1, 'Spinach', 'VEG-004', 'bunch', 20, 12, 30, 10],
        [1, 'Cauliflower', 'VEG-005', 'pc', 35, 22, 4, 8],
        [2, 'Banana', 'FRT-001', 'dozen', 60, 42, 25, 6],
        [2, 'Apple', 'FRT-002', 'kg', 180, 140, 18, 5],
        [2, 'Papaya', 'FRT-003', 'pc', 50, 30, 3, 5],
        [3, 'Milk 1L', 'DRY-001', 'pc', 62, 54, 40, 12],
        [3, 'Paneer 200g', 'DRY-002', 'pc', 90, 72, 14, 6],
        [4, 'Basmati Rice', 'GRC-001', 'kg', 120, 95, 60, 10],
        [4, 'Toor Dal', 'GRC-002', 'kg', 160, 128, 6, 8],
    ];
    $stmt = $pdo->prepare('INSERT INTO products (category_id,name,sku,unit,price,cost,stock,reorder_level) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($products as $p) {
        $stmt->execute($p);
    }

    // 30 days of demo sales so the dashboard has something to show
    mt_srand(42);
    $customers = ['Walk-in', 'Ravi Sharma', 'Priya Das', 'Amit Roy', 'Sneha Gupta', 'Walk-in', 'Rahul Sen'];
    $methods = ['cash', 'upi', 'upi', 'card'];
    $insInv = $pdo->prepare('INSERT INTO invoices (number,customer,phone,subtotal,tax,total,payment_method,created_at) VALUES (?,?,?,?,?,?,?,?)');
    $insItem = $pdo->prepare('INSERT INTO invoice_items (invoice_id,product_id,qty,price,line_total) VALUES (?,?,?,?,?)');
    $n = 1;
    for ($d = 29; $d >= 0; $d--) {
        $bills = mt_rand(3, 9);
        for ($b = 0; $b < $bills; $b++) {
            $lines = [];
            $subtotal = 0;
            foreach (array_rand($products, mt_rand(2, 4)) as $idx) {
                $qty = mt_rand(1, 4);
                $price = $products[$idx][4];
                $lines[] = [$idx + 1, $qty, $price, $qty * $price];
                $subtotal += $qty * $price;
            }
            $tax = round($subtotal * 0.05, 2);
            $date = date('Y-m-d H:i:s', strtotime("-{$d} days") - mt_rand(0, 36000));
            $insInv->execute([
                sprintf('INV-%05d', $n++), $customers[array_rand($customers)], null,
                $subtotal, $tax, $subtotal + $tax, $methods[array_rand($methods)], $date,
            ]);
            $id = (int) $pdo->lastInsertId();
            foreach ($lines as $l) {
                $insItem->execute([$id, ...$l]);
            }
        }
    }
}
