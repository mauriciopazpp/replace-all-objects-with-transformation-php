<?php

namespace App;

use Algolia\AlgoliaSearch\Api\SearchClient;
use Algolia\AlgoliaSearch\Configuration\SearchConfig;

class AlgoliaSearchService
{
    private $client;
    private $indexName;

    public function __construct(string $appId, string $apiKey, string $indexName, string $region = 'us')
    {
        $config = SearchConfig::create($appId, $apiKey);
        $config->setTransformationRegion($region);
        
        $this->client = SearchClient::createWithConfig($config);
        $this->indexName = $indexName;
    }

    public function replaceAllObjectsWithTransformation(array $records, int $batchSize = 100)
    {
        return $this->client->replaceAllObjectsWithTransformation(
            $this->indexName,
            $records,
            $batchSize
        );
    }
}
