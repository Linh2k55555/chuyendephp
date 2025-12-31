<?php
class Database {
  private static $instance = null;
  private $pdo;

  private function __construct() {
    $c = require __DIR__ . '/../config/database.php';
    $this->pdo = new PDO(
      "mysql:host={$c['host']};dbname={$c['dbname']};charset={$c['charset']}",
      $c['user'],
      $c['pass'],
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
  }

  public static function getInstance() {
    if (!self::$instance) {
      self::$instance = new Database();
    }
    return self::$instance->pdo;
  }
}
