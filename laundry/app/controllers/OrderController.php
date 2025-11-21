<?php
class OrderController {
    protected $pdo;
    public function __construct($pdo){ $this->pdo=$pdo; }
    public function store($data){
        $stmt = $this->pdo->prepare("INSERT INTO orders (order_code,user_id,service_type,weight,price,status,created_at) VALUES (?,1,?,?,?,'pending',NOW())");
        $stmt->execute(['LND-'.time(), $data['service_type'] ?? 'kg', $data['weight'] ?? null, $data['price'] ?? 0]);
        // send WA (stub)
        return true;
    }
}
