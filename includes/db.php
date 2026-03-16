<?php
/**
 * db.php — PDO Database Connection (Singleton)
 * ProjectPortfolio | Instructor Engagement Platform
 */

class DB {
    private static ?PDO $instance = null;

    public static function connect(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // In production, log this — never expose to browser
                if (APP_ENV === 'development') {
                    die('Database connection failed: ' . $e->getMessage());
                }
                die('Service temporarily unavailable.');
            }
        }
        return self::$instance;
    }

    // Prevent instantiation
    private function __construct() {}
    private function __clone() {}
}

/**
 * Convenience helper — use anywhere:
 *   $rows = db_query("SELECT * FROM students WHERE class_id = ?", [$classId]);
 */
function db_query(string $sql, array $params = []): array {
    $stmt = DB::connect()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_execute(string $sql, array $params = []): int {
    $stmt = DB::connect()->prepare($sql);
    $stmt->execute($params);
    return (int) DB::connect()->lastInsertId();
}
?>
