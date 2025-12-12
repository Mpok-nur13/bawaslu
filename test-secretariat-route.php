<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "=== TEST SECRETARIAT ROUTES ===\n\n";

// Get all routes
$routes = Route::getRoutes();

echo "Routes untuk secretariats:\n\n";

foreach ($routes as $route) {
    $uri = $route->uri();
    if (str_contains($uri, 'secretariat')) {
        $methods = implode('|', $route->methods());
        $name = $route->getName() ?? '-';
        $action = $route->getActionName();
        
        echo "URI: {$uri}\n";
        echo "Methods: {$methods}\n";
        echo "Name: {$name}\n";
        echo "Action: {$action}\n";
        echo "---\n";
    }
}

echo "\n=== SELESAI ===\n";
