<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Service;

try {
    $count = Service::count();
    echo "Services count: " . $count . "\n";
    
    if ($count == 0) {
        echo "No services found. Creating test service...\n";
        Service::create([
            'title' => 'Test Service',
            'name' => 'Test Service',
            'description' => 'This is a test service',
            'price' => 1000000,
            'price_unit' => 'bulan',
            'icon' => 'fas fa-test',
            'image' => 'test.jpg'
        ]);
        echo "Test service created!\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
