<?php
class OrderModel {
    protected $pdo;
    public function __construct($pdo){ $this->pdo=$pdo; }
    public function all(){ $stmt = $this->pdo->query('SELECT * FROM orders'); return $stmt->fetchAll(PDO::FETCH_ASSOC); }
}
