<?php

use App\Infrastructure\Controllers\LoginController;
use App\Infrastructure\Controllers\StockController;
use App\Infrastructure\Controllers\ProductController;

return [
    'GET' => [
        // Tester la reponse de l'API
        '/api/ping' => [
            'handler' => function() {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'message' => 'L\'API est accessible !']);
            },
            'secure' => false
        ], 
        // Lister tout les produits
        '/api/products' => [
            'controllers' => ProductController::class,
            'method'     => 'list',
            'secure'     => true
        ],
        // Voir un produit
        '/api/products' => [
            'controllers' => ProductController::class,
            'method'     => 'list',
            'secure'     => true
        ],
    ],
    'POST' => [
        // generer un Token JWT
        '/api/login' => [
            'controllers' => LoginController::class,
            'method'     => 'handleRequest',
            'secure'     => false
        ],
        // Créer un produit
        '/api/products' => [
            'controllers' => ProductController::class,
            'method'     => 'create',
            'secure'     => true
        ],
        // Créer un mouvement de stock ADD/REMOVE
        '/api/stock' => [
            'controllers' => StockController::class,
            'method'     => 'handleRequest',
            'secure'     => true
        ]
    ],
    'PUT' => [
        // Modifier un produit
        '/api/products' => [
            'controllers' => ProductController::class,
            'method'     => 'update',
            'secure'     => true
        ]
    ],
    'DELETE' => [
        // Supprimer un produit
        '/api/products' => [
            'controllers' => ProductController::class,
            'method'     => 'delete',
            'secure'     => true
        ]
    ],
];