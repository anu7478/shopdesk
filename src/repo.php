<?php
declare(strict_types=1);

/** Data-access functions. Every query uses prepared statements. */

function dashboard_stats(): array
{
    $pdo = db();
    $today = date('Y-m-d');
    $q = fn(string $sql, array $p = []) => (function () use ($pdo, $sql, $p) {
        $s = $pdo->prepare($sql);
        $s->execute($p);
        return $s;
    })();

    $todaySales = (float) $q("SELECT COALESCE(SUM(total),0) FROM invoices WHERE date(created_at)=?", [$today])->fetchColumn();
    $monthSales = (float) $q("SELECT COALESCE(SUM(total),0) FROM invoices WHERE created_at >= date('now','-30 days')")->fetchColumn();
    $bills = (int) $q("SELECT COUNT(*) FROM invoices WHERE created_at >= date('now','-30 days')")->fetchColumn();
    $profit = (float) $q("SELECT COALESCE(SUM(ii.line_total - ii.qty*p.cost),0)
        FROM invoice_items ii JOIN products p ON p.id=ii.product_id
        JOIN invoices i ON i.id=ii.invoice_id WHERE i.created_at >= date('now','-30 days')")->fetchColumn();

    $daily = $q("SELECT date(created_at) d, SUM(total) t FROM invoices
        WHERE created_at >= date('now','-13 days') GROUP BY d ORDER BY d")->fetchAll();

    $top = $q("SELECT p.name, SUM(ii.qty) qty, SUM(ii.line_total) revenue
        FROM invoice_items ii JOIN products p ON p.id=ii.product_id
        GROUP BY p.id ORDER BY revenue DESC LIMIT 5")->fetchAll();

    $byMethod = $q("SELECT payment_method m, SUM(total) t FROM invoices GROUP BY m")->fetchAll();

    $low = $q("SELECT name, stock, unit, reorder_level FROM products WHERE stock <= reorder_level ORDER BY stock")->fetchAll();

    $recent = $q("SELECT * FROM invoices ORDER BY created_at DESC LIMIT 6")->fetchAll();

    return compact('todaySales', 'monthSales', 'bills', 'profit', 'daily', 'top', 'byMethod', 'low', 'recent');
}

function all_products(string $search = ''): array
{
    $s = db()->prepare("SELECT p.*, c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id
        WHERE p.name LIKE :q OR p.sku LIKE :q ORDER BY p.name");
    $s->execute([':q' => "%$search%"]);
    return $s->fetchAll();
}

function categories(): array
{
    return db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
}

function save_product(array $in, ?int $id = null): void
{
    $data = [
        (int) $in['category_id'], trim($in['name']), strtoupper(trim($in['sku'])), trim($in['unit']),
        (float) $in['price'], (float) $in['cost'], (float) $in['stock'], (float) $in['reorder_level'],
    ];
    if ($id) {
        db()->prepare('UPDATE products SET category_id=?,name=?,sku=?,unit=?,price=?,cost=?,stock=?,reorder_level=? WHERE id=?')
            ->execute([...$data, $id]);
    } else {
        db()->prepare('INSERT INTO products (category_id,name,sku,unit,price,cost,stock,reorder_level) VALUES (?,?,?,?,?,?,?,?)')
            ->execute($data);
    }
}

/**
 * Creates an invoice inside a transaction and reduces stock.
 * Rejects the whole bill if any line would push stock below zero.
 */
function create_invoice(string $customer, string $phone, string $method, array $items): int
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $subtotal = 0;
        $lines = [];
        $get = $pdo->prepare('SELECT * FROM products WHERE id=?');
        foreach ($items as $pid => $qty) {
            $qty = (float) $qty;
            if ($qty <= 0) {
                continue;
            }
            $get->execute([(int) $pid]);
            $p = $get->fetch();
            if (!$p) {
                throw new RuntimeException('Unknown product.');
            }
            if ($p['stock'] < $qty) {
                throw new RuntimeException("Not enough stock for {$p['name']} (only {$p['stock']} {$p['unit']} left).");
            }
            $line = $qty * $p['price'];
            $subtotal += $line;
            $lines[] = [$p['id'], $qty, $p['price'], $line];
        }
        if (!$lines) {
            throw new RuntimeException('Add at least one item to the bill.');
        }
        $tax = round($subtotal * 0.05, 2);
        $next = (int) $pdo->query('SELECT COALESCE(MAX(id),0)+1 FROM invoices')->fetchColumn();
        $pdo->prepare('INSERT INTO invoices (number,customer,phone,subtotal,tax,total,payment_method,created_at) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([sprintf('INV-%05d', $next), $customer ?: 'Walk-in', $phone, $subtotal, $tax, $subtotal + $tax, $method, date('Y-m-d H:i:s')]);
        $invId = (int) $pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO invoice_items (invoice_id,product_id,qty,price,line_total) VALUES (?,?,?,?,?)');
        $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id=?');
        foreach ($lines as $l) {
            $ins->execute([$invId, ...$l]);
            $dec->execute([$l[1], $l[0]]);
        }
        $pdo->commit();
        return $invId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function invoices(int $limit = 50): array
{
    $s = db()->prepare('SELECT * FROM invoices ORDER BY created_at DESC LIMIT ?');
    $s->bindValue(1, $limit, PDO::PARAM_INT);
    $s->execute();
    return $s->fetchAll();
}

function invoice(int $id): ?array
{
    $s = db()->prepare('SELECT * FROM invoices WHERE id=?');
    $s->execute([$id]);
    $inv = $s->fetch();
    if (!$inv) {
        return null;
    }
    $s = db()->prepare('SELECT ii.*, p.name, p.unit FROM invoice_items ii JOIN products p ON p.id=ii.product_id WHERE invoice_id=?');
    $s->execute([$id]);
    $inv['items'] = $s->fetchAll();
    return $inv;
}
