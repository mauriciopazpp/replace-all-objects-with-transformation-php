<?php

require __DIR__ . '/bootstrap.php';

use App\AlgoliaSearchService;

$appId = env('ALGOLIA_APP_ID');
$apiKey = env('ALGOLIA_API_KEY');
$indexName = env('ALGOLIA_INDEX_NAME', 'test-index');
$region = env('ALGOLIA_REGION', 'us');

if (!$appId || !$apiKey || !$indexName) {
    echo "Error: ALGOLIA_APP_ID, ALGOLIA_API_KEY or ALGOLIA_INDEX_NAME not set in .env\n";
    exit(1);
}

try {
    $algolia = new AlgoliaSearchService($appId, $apiKey, $indexName, $region);
    $records = [
        ['objectID' => '1', 'name' => 'Product 1'],
        ['objectID' => '2', 'name' => 'Product 2'],
    ];
    echo "Replacing all objects with transformation in index '$indexName'...\n";
    $response = $algolia->replaceAllObjectsWithTransformation($records, 3);
    echo "Response:\n";
    echo json_encode($response, JSON_PRETTY_PRINT) . "\n";
} catch (\Exception $e) {
    echo "Error during Algolia operations: " . $e->getMessage() . "\n";
}
