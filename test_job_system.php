<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: __DIR__)
    ->withRouting(
        web: __DIR__.'/routes/web.php',
        commands: __DIR__.'/routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing Job Application System...\n";

try {
    // Test basic model access
    $jobCount = App\Models\Job::count();
    $userCount = App\Models\User::count();
    $applicationCount = App\Models\JobApplication::count();
    
    echo "Jobs: $jobCount\n";
    echo "Users: $userCount\n";
    echo "Applications: $applicationCount\n";
    
    // Test job with applications relationship
    $job = App\Models\Job::with('applications')->first();
    if ($job) {
        echo "Job: {$job->title}\n";
        echo "Applications for this job: " . $job->applications->count() . "\n";
    }
    
    echo "✅ Job application system is working correctly!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
