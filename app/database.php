<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = strtolower((string) (getenv('DB_DRIVER') ?: 'sqlite'));

    if ($driver === 'mysql') {
        $host = (string) (getenv('DB_HOST') ?: '127.0.0.1');
        $port = (string) (getenv('DB_PORT') ?: '3306');
        $dbname = (string) (getenv('DB_NAME') ?: 'probite_crud');
        $user = (string) (getenv('DB_USER') ?: 'root');
        $pass = (string) (getenv('DB_PASS') ?: '');

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    }

    $projectRoot = dirname(__DIR__);
    $relPath = (string) (getenv('DB_SQLITE_PATH') ?: 'storage/probite.sqlite');
    $sqlitePath = str_starts_with($relPath, '/') ? $relPath : ($projectRoot . '/' . $relPath);
    $dir = dirname($sqlitePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $dsn = 'sqlite:' . $sqlitePath;
    $pdo = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS menu_nutrisi (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            workspace_id TEXT NOT NULL,
            nama_menu TEXT NOT NULL,
            deskripsi TEXT NOT NULL,
            kategori TEXT NOT NULL,
            tujuan_diet TEXT NOT NULL,
            bahan_utama TEXT NOT NULL,
            protein_gram INTEGER NOT NULL,
            kalori_kkal INTEGER NOT NULL,
            created_at TEXT NOT NULL
        )'
    );
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_workspace_created ON menu_nutrisi (workspace_id, created_at)');

    seed_demo_if_empty($pdo, workspace_id());

    return $pdo;
}

function seed_demo_if_empty(PDO $pdo, string $wsId): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM menu_nutrisi WHERE workspace_id = ?');
    $stmt->execute([$wsId]);
    if ((int) $stmt->fetchColumn() > 0) {
        return;
    }

    $samples = [
        [
            'PROSHAKE+ Double Choco',
            'Minuman shake tinggi protein praktis setelah latihan beban dengan rasa cokelat rendah gula.',
            'ProShake & Ready-to-Drink',
            'Muscle Gain / Bulking',
            'Whey & Susu Skim',
            28,
            240,
            date('Y-m-d H:i:s', time() - 3600 * 5),
        ],
        [
            'Grilled Chicken Quinoa Bowl',
            'Potongan dada ayam panggang bumbu rempah dengan quinoa dan sayuran kukus.',
            'ProBite Corner High-Protein',
            'Lean Cut / Fat Loss',
            'Dada Ayam & Quinoa',
            36,
            410,
            date('Y-m-d H:i:s', time() - 3600 * 4),
        ],
        [
            'Tempeh Edamame Power Box',
            'Kombinasi tempe panggang dan edamame kaya protein nabati serta serat pangan.',
            'Plant-Based & Fiber Bowl',
            'Daily Maintenance',
            'Tempe & Edamame',
            24,
            350,
            date('Y-m-d H:i:s', time() - 3600 * 3),
        ],
        [
            'ProShake Matcha Oat Boost',
            'Perpaduan matcha, oat utuh, dan protein untuk energi pagi hari yang stabil.',
            'ProShake & Ready-to-Drink',
            'Daily Maintenance',
            'Protein Isolate & Oat',
            25,
            265,
            date('Y-m-d H:i:s', time() - 3600 * 2),
        ],
        [
            'Beef Teriyaki Shirataki Plate',
            'Daging sapi rendah lemak saus teriyaki ringan dengan mie shirataki tinggi serat.',
            'ProBite Corner High-Protein',
            'Lean Cut / Fat Loss',
            'Daging Sapi Has Dalam',
            34,
            380,
            date('Y-m-d H:i:s', time() - 3600),
        ],
    ];

    $insert = $pdo->prepare(
        'INSERT INTO menu_nutrisi
            (workspace_id, nama_menu, deskripsi, kategori, tujuan_diet, bahan_utama, protein_gram, kalori_kkal, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    foreach ($samples as $row) {
        $insert->execute([
            $wsId,
            $row[0],
            $row[1],
            $row[2],
            $row[3],
            $row[4],
            $row[5],
            $row[6],
            $row[7],
        ]);
    }
}

function escape_like(string $input): string
{
    return str_replace(['\', '%', '_'], ['\\', '\%', '\_'], $input);
}
