<?php
// api/index.php

require_once __DIR__ . '/../vendor/autoload.php';

use MyValuableVolatileMarketplace\Model\Repository;
use MyValuableVolatileMarketplace\Model\Product;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();
if (!isset($_SESSION['repository'])) {
    $_SESSION['repository'] = new Repository();
}
$repository = $_SESSION['repository'];

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Fetch all products
        $products = $repository->getProducts();
        $response = array_map(fn($p) => $p->toArray(), $products);
        echo json_encode($response);
        break;
        
    case 'POST':
        // Create a new product
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['name']) || !isset($input['description']) || !isset($input['price'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }
        
        $product = new Product(
            0,
            $input['name'],
            $input['description'],
            floatval($input['price']),
            []
        );
        
        $repository->addProduct($product);
        echo json_encode($product->toArray());
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}


