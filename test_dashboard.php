<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Modules\Auth\Models\User::where('email', 'admin@nexus-itsm.local')->first();
if (!$user) {
    echo "No user";
    exit;
}

// Log in the user
Auth::login($user);

// Create request to dashboard
$request = Illuminate\Http\Request::create('/dashboard', 'GET');
$response = app()->handle($request);

if ($response->getStatusCode() !== 200) {
    echo "ERROR " . $response->getStatusCode() . "\n";
    if ($response->exception) {
        echo $response->exception->getMessage() . "\n";
        echo $response->exception->getTraceAsString();
    }
} else {
    echo "SUCCESS\n";
    $content = $response->getContent();
    // check if it has the sidebar
    if (strpos($content, 'NEXUS ITSM') !== false) {
        echo "Contains NEXUS ITSM\n";
    }
}
