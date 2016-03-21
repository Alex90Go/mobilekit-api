<?php
/**
 * PDO wrapper (same shape as webpanel-core's).
 */
class Database {
    private static $pdo = null;

    public static function pdo() {
        if (self::$pdo === null) {
            $c   = Config::get('db');
            $dsn = 'mysql:host=' . $c['host']
                 . ';dbname=' . $c['name']
                 . ';charset=' . $c['charset'];
            self::$pdo = new PDO($dsn, $c['user'], $c['pass'], array(
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ));
        }
        return self::$pdo;
    }

    public static function fetch($sql, $params = array()) {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function run($sql, $params = array()) {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }
}
