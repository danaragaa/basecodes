<?php
$host = "localhost";
$user = "root";
$passw = "";
$db = "basecodes";

$conn = mysqli_connect($host, $user, $passw, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . PHP_EOL);
}

function ensureColumn(mysqli $conn, string $table, string $column, string $definition): void
{
    $safeTable = mysqli_real_escape_string($conn, $table);
    $safeColumn = mysqli_real_escape_string($conn, $column);
    $check = mysqli_query($conn, "SHOW COLUMNS FROM `$safeTable` LIKE '$safeColumn'");

    if ($check === false) {
        throw new Exception("Failed to check column $table.$column: " . mysqli_error($conn));
    }

    $exists = mysqli_num_rows($check) > 0;
    mysqli_free_result($check);

    if (!$exists) {
        $alterSql = "ALTER TABLE `$safeTable` ADD COLUMN `$safeColumn` $definition";
        if (!mysqli_query($conn, $alterSql)) {
            throw new Exception("Failed to add column $table.$column: " . mysqli_error($conn));
        }
    }
}

try {
    $createStatements = [
        "CREATE TABLE IF NOT EXISTS `materi_html` (
            `id` int NOT NULL AUTO_INCREMENT,
            `h2` varchar(100) NOT NULL,
            `descript` varchar(10000) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci",
        "CREATE TABLE IF NOT EXISTS `materi_css` (
            `id` int NOT NULL AUTO_INCREMENT,
            `h2` varchar(100) NOT NULL,
            `h3` varchar(100) DEFAULT NULL,
            `descript` varchar(10000) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci",
        "CREATE TABLE IF NOT EXISTS `materi_css_tambahan` (
            `id` int NOT NULL AUTO_INCREMENT,
            `list1` varchar(255) DEFAULT NULL,
            `list2` varchar(255) DEFAULT NULL,
            `list3` varchar(255) DEFAULT NULL,
            `list4` varchar(255) DEFAULT NULL,
            `list5` varchar(255) DEFAULT NULL,
            `list6` varchar(255) DEFAULT NULL,
            `code` text,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci",
        "CREATE TABLE IF NOT EXISTS `materi_mysql` (
            `id` int NOT NULL AUTO_INCREMENT,
            `h2` varchar(100) NOT NULL,
            `list` varchar(1000) DEFAULT NULL,
            `descript` varchar(1000) DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci",
        "CREATE TABLE IF NOT EXISTS `materi_php` (
            `id` int NOT NULL AUTO_INCREMENT,
            `h2` varchar(100) NOT NULL,
            `h3` varchar(100) DEFAULT NULL,
            `descript` varchar(1000) DEFAULT NULL,
            `code` text,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci"
    ];

    foreach ($createStatements as $statement) {
        if (!mysqli_query($conn, $statement)) {
            throw new Exception("Migration failed: " . mysqli_error($conn));
        }
    }

    ensureColumn($conn, "materi_html", "h2", "varchar(100) NOT NULL DEFAULT ''");
    ensureColumn($conn, "materi_html", "descript", "varchar(10000) NOT NULL DEFAULT ''");

    ensureColumn($conn, "materi_css", "h2", "varchar(100) NOT NULL DEFAULT ''");
    ensureColumn($conn, "materi_css", "h3", "varchar(100) DEFAULT NULL");
    ensureColumn($conn, "materi_css", "descript", "varchar(10000) NOT NULL DEFAULT ''");

    ensureColumn($conn, "materi_mysql", "h2", "varchar(100) NOT NULL DEFAULT ''");
    ensureColumn($conn, "materi_mysql", "list", "varchar(1000) DEFAULT NULL");
    ensureColumn($conn, "materi_mysql", "descript", "varchar(1000) DEFAULT NULL");

    ensureColumn($conn, "materi_php", "h2", "varchar(100) NOT NULL DEFAULT ''");
    ensureColumn($conn, "materi_php", "h3", "varchar(100) DEFAULT NULL");
    ensureColumn($conn, "materi_php", "descript", "varchar(1000) DEFAULT NULL");
    ensureColumn($conn, "materi_php", "code", "text");

    echo "Migration completed successfully." . PHP_EOL;
} catch (Exception $exception) {
    die($exception->getMessage() . PHP_EOL);
}

mysqli_close($conn);
