<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::create('/')
);
@mkdir(__DIR__.'/deploy_github_pages');
file_put_contents(__DIR__.'/deploy_github_pages/index.html', $response->getContent());
