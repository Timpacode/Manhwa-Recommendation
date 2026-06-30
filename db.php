<?php
// PostgreSQL-compatible database connection wrapper.
// Use environment variables for deployment.
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'dbmanhwareco';
$user = getenv('DB_USER') ?: 'postgres';
$password = getenv('DB_PASSWORD') ?: '$Sharp009051312345';
$sslmode = getenv('DB_SSLMODE') ?: 'prefer';

if ($driver === 'pgsql') {
    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode={$sslmode}";
} else {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
}

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

if (!function_exists('mysqli_report')) {
    function mysqli_report($flags) {
        return true;
    }
}

if (!defined('MYSQLI_REPORT_ERROR')) {
    define('MYSQLI_REPORT_ERROR', 1);
}
if (!defined('MYSQLI_REPORT_STRICT')) {
    define('MYSQLI_REPORT_STRICT', 2);
}

$conn = new DatabaseConnection($pdo);

class DatabaseConnection {
    private PDO $pdo;
    public string $error = '';

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function prepare(string $sql): DatabaseStatement {
        return new DatabaseStatement($this->pdo->prepare($sql));
    }

    public function query(string $sql) {
        try {
            $stmt = $this->pdo->query($sql);
            return new DatabaseResult($stmt->fetchAll(PDO::FETCH_ASSOC));
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    public function close(): void {
        // PDO closes connection automatically when script ends.
    }
}

class DatabaseStatement {
    private PDOStatement $stmt;
    private array $paramRefs = [];
    private array $bindResultRefs = [];
    private ?array $buffered = null;
    public int $num_rows = 0;
    public string $error = '';

    public function __construct(PDOStatement $stmt) {
        $this->stmt = $stmt;
    }

    public function bind_param(string $types, &...$vars): bool {
        $this->paramRefs = $vars;
        return true;
    }

    public function execute(): bool {
        try {
            $params = [];
            foreach ($this->paramRefs as $param) {
                $params[] = $param;
            }
            $result = $this->stmt->execute($params);
            if ($this->buffered !== null) {
                $this->buffered = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
                $this->num_rows = count($this->buffered);
            }
            return $result;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    public function get_result(): DatabaseResult {
        $rows = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        return new DatabaseResult($rows);
    }

    public function store_result(): bool {
        $this->buffered = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->num_rows = count($this->buffered);
        return true;
    }

    public function bind_result(&...$vars): bool {
        $this->bindResultRefs = $vars;
        return true;
    }

    public function fetch(): bool {
        if ($this->buffered === null) {
            $this->buffered = $this->stmt->fetchAll(PDO::FETCH_NUM);
        }

        $row = array_shift($this->buffered);
        if ($row === null) {
            return false;
        }

        foreach ($this->bindResultRefs as $index => &$ref) {
            $ref = $row[$index] ?? null;
        }

        return true;
    }

    public function close(): void {
        // Statement cleanup is automatic when script ends.
    }
}

class DatabaseResult {
    private array $rows;
    private int $index = 0;
    public int $num_rows;

    public function __construct(array $rows) {
        $this->rows = $rows;
        $this->num_rows = count($rows);
    }

    public function fetch_assoc(): ?array {
        if (!isset($this->rows[$this->index])) {
            return null;
        }
        return $this->rows[$this->index++];
    }

    public function fetch_row(): ?array {
        if (!isset($this->rows[$this->index])) {
            return null;
        }
        $row = array_values($this->rows[$this->index++]);
        return $row;
    }
}
?>
