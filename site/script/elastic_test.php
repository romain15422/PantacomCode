<?php

use Elasticsearch\ClientBuilder;
require '../vendor/autoload.php';
$client = ClientBuilder::create()->build();
$hosts = [
  'https://i-o-optimized-deployment-e203a9.es.europe-west1.gcp.cloud.es.io:9243',
];
$client = ClientBuilder::create()
  ->setHosts($hosts)
  ->setBasicAuthentication('elastic', '909is90NNPrkgnSxZRUgfsKi')
  ->build();


$params = [
  'index' => 'pantacom_products',
  'id'    => 'my_id',
  'body'  => ['testField' => 'abc']
];

$response = $client->index($params);
print_r($response);




/*

<!-- from elasticsearch import Elasticsearch
from datetime import datetime

import requests
from requests.auth import AuthBase

requests.packages.urllib3.disable_warnings()





// es = Elasticsearch(
//   ['https://i-o-optimized-deployment-e203a9.es.europe-west1.gcp.cloud.es.io:9243'],
//   ca_certs=False,
//   verify_certs=False,
//   http_auth=('elastic', '909is90NNPrkgnSxZRUgfsKi')
// )

// # doc = {
// #     'author': 'kimchy',
// #     'text': 'Elasticsearch: cool. bonsai cool.',
// #     'timestamp': datetime.now(),
// # }
// # res = es.index(index="test-index", id=1, body=doc)
// # print(res['result'])


// res = es.get(index="test-index", id=1)
// print(res['_source']) -->

*/