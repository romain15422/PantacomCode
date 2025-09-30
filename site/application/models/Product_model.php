<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Elastic Search Connexion */
require APPPATH . "../vendor/autoload.php";
use Elasticsearch\ClientBuilder;


class Product_model extends Core_Model
{
	public function __construct()
	{
		parent::__construct();
		get_ci_core_construct();
		//default location
		$this->default_location_id = 0;
		if (!empty($this->session->userdata('modesy_default_location'))) {
			$this->default_location_id = $this->session->userdata('modesy_default_location');
		}
	}


	public function get_elastic_products($category_id, $random = false, $ponderation = null, $first_products_id = null){
		$hosts = [
			'https://i-o-optimized-deployment-144b81.es.europe-west1.gcp.cloud.es.io:9243',
		];
		$elastic_password = getenv('ELASTIC_PASSWORD');
		$client = ClientBuilder::create()
			->setHosts($hosts)
			->setBasicAuthentication('elastic', $elastic_password)
			->build();
		$initialSize = 24;
		$additionalSize = 48;
		$offsetParam = isset($this->input->get()['offset']) ? (int)$this->input->get()['offset'] : 0;
		if ($offsetParam == 0) {
			$offset = 0;
		} elseif ($offsetParam == 1) {
			$offset = 24;
		} else {
			$offset = 24 + ($offsetParam - 1) * $additionalSize;
		}
		$size = $offsetParam == 0 ? $initialSize : $additionalSize;
		$params = [
			"index" => $this->general_settings->elastic_index_name,
			"body"  => [
				"from" => $offset,
				"size" => $size,
				"query" => [
					"bool" => [
						"filter" => []
					]
				],
				"collapse" => [
					"field" => "ref.keyword"
				],
				"aggs" => [
					"facets" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"terms" => [
									"field" => "string_facet.facet_name",
									"size" => "10000"
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								],
							]
						]
					],
					"categories" => [
						"terms" => [
							"field" => "category.keyword"
						]
					],
					"certifications" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Certification"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"marques" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Marque"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"marquages" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Marquage"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"Pays de marquage" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Pays de marquage"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					]
				]
			]
		];

		$prefix = isset($this->input->get()['search']) ? strtolower(substr($this->input->get()['search'], 0, 2)) : false;
		if ($prefix && in_array($prefix, ['pr', 'pn'])) {
			$params['body']['query'] = [
				"wildcard" => [
					"ref" => [
						"value" => $this->input->get()['search'] . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
		} else if (isset($this->input->get()['search']) && substr($this->input->get()['search'], 0, 1) == ':') {
			$term_to_search = strtoupper(str_replace(':', '', $this->input->get()['search']));
			$params['body']['query']['bool']['must'][] = [
				"wildcard" => [
					"ref_interne.keyword" => [
						"value" => '*' . $term_to_search . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
		} else if (isset($this->input->get()['search']) && strlen($this->input->get()['search']) >= 2) {
			$query_string = $this->input->get()['search'];
			$first_word = explode(' ', trim($query_string))[0];
			$params['body']['query']['bool']['should'][] = [
				"multi_match" => [
					"query" => $query_string,
					"fields" => [
						"title^5",
						"description",
						"custom_fieds^3"
					]
				]
			];
			$params['body']['query']['bool']['should'][] = [
				"wildcard" => [
					"title" => [
						"value" => $first_word . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
			$params['body']['query']['bool']['should'][] = [
				"multi_match" => [
					"query" => $first_word,
					"fields" => [
						"title"
					],
					"boost" => 10
				]
			];
		}

		if (isset($this->input->get()['sort'])) {
			$sorting = ($this->input->get()['sort'] == 'lowest_price') ? 'asc' : 'desc';
			$params["body"]["sort"] = [
				"_script" => [
					"type" => "number",
					"script" => [
						"lang" => "painless",
						"source" => "
							if (doc['price'].value == 0) {
								return params.sorting == 'asc' ? Double.POSITIVE_INFINITY : -1;
							} else {
								return params.sorting == 'asc' ? doc['price'].value : -doc['price'].value;
							}",
						"params" => [
							"sorting" => $sorting
						]
					],
					"order" => $sorting == 'asc' ? 'asc' : 'desc'
				]
			];
		} else if ($random) {
			$params['body']['sort'] = [
				'_script' => [
					'type' => 'number',
					'script' => [
						'lang' => 'painless',
						'source' => 'Math.random()'
					],
					'order' => 'asc'
				]
			];
		}

		$filters = [];
		$key_exclude = ['qte_min', 'qte_max', 'p_min', 'p_max', '0', 'sort', 'offset', 'category_id', 'search', 'slug', 'category_ponderation', 'first_products_id' ];
		foreach ($this->input->get() as $key => $val) {
			if (!is_array($val)) {
				$vals = [$val];
			} else {
				$vals = $val;
			}
			foreach ($vals as $val) {
				if (!in_array($key, $key_exclude) && !empty($val)) {
					if ($key !== 'category_ponderation' && $key !== 'first_products_id') { 
						$key = str_replace('filter_coloris', 'Couleur', $key);
						$key = str_replace('_', ' ', $key);
						$key = str_replace('+', ' ', $key);
						$val = str_replace('_', ' ', $val);
						$val = str_replace('+', ' ', $val);
						$params['body']['query']['bool']['filter'][] = [
							"nested" => [
								"path" => "string_facet",
								"query" => [
									"bool" => [
										"filter" => [
											["term" => ["string_facet.facet_name" => $key]],
											["term" => ["string_facet.facet_value" => $val]]
										]
									]
								]
							]
						];
					}
				}
			}
		}

		foreach (['Marque', 'Marquage', 'Certification','Pays de marquage'] as $filter) {
			$values = $this->input->get($filter, TRUE);
			json_encode(['values' => $values]);
			if ($values) {
				// S'assurer que $values est toujours un tableau
				if (!is_array($values)) {
					$values = [$values];
				}
				$params['body']['query']['bool']['filter'][] = [
					"nested" => [
						"path" => "string_facet",
						"query" => [
							"bool" => [
								"must" => [
									["match" => ["string_facet.facet_name" => $filter]],
									["terms" => ["string_facet.facet_value" => $values]]
								]
							]
						]
					]
				];
			}
		}

		if($category_id) {
			$params['body']['query']['bool']['must'][] = [
				"term" => [
					"category" => $category_id
				]
			];
		}
		$params['body']['aggs']['categories'] = [
			"terms" => [
				"field" => "category.keyword"
			]
		];
		$p_min = isset($this->input->get()['p_min']) ? $this->input->get()['p_min'] : 0;
		$p_max = isset($this->input->get()['p_max']) ? $this->input->get()['p_max'] : 0;
		if($p_min > 0) {
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"price" => [
						"gte" => $p_min * 100
					]
				]
			];
		}
		if($p_max > 0) {
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"price" => [
						"lte" => $p_max * 100
					]
				]
			];
		}
		$qte_min = isset($this->input->get()['qte_min']) ? $this->input->get()['qte_min'] : 0;
		$qte_max = isset($this->input->get()['qte_max']) ? $this->input->get()['qte_max'] : 0;
		if($qte_max > 0) {
			$qte_max = $qte_max == 5000 ? 10000 : $qte_max;
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"qte" => [
						"lte" => $qte_max
					]
				]
			];
		}
		$elastic_res = $client->search($params);
		$aggregations = $elastic_res['aggregations'];
		$buckets = [];

		// Process buckets for colors, fabrication, and main material
		foreach (['Couleur', 'Fabrication', 'Matière principale', 'Thématique'] as $key) {
			$bucket = array_filter($aggregations['facets']['names']['buckets'], function ($bucket) use ($key) {
				return $bucket['key'] === $key;
			});
			$buckets[$key] = reset($bucket)['values']['buckets'] ?? [];
		}

		// Process buckets for certifications, brands, markings, and marking countries
		foreach (['certifications', 'marques', 'marquages', 'Pays de marquage'] as $key) {
			$buckets[ucfirst($key)] = $aggregations[$key]['names']['values']['buckets'];
		}
		ksort($buckets);
		$category_buckets = [];
		if (isset($elastic_res['aggregations']['categories'])) {
			$temp_category_buckets = $elastic_res['aggregations']['categories']['buckets'];
			foreach ($temp_category_buckets as $category_bucket) {
				$category = get_category($category_bucket['key']);
				$category_buckets[$category_bucket['key']] = ['category' => $category, 'count' => $category_bucket['doc_count']];
			}
		}

		if($ponderation && $category_id == null && !isset($this->input->get()['sort']) && !isset($this->input->get()['search']) && !isset($this->input->get()['filter_coloris']) && !isset($this->input->get()['filter'])){
			$nbelastic = count($elastic_res['hits']['hits']);
			if(is_string($ponderation)){
				$ponderation = json_decode($ponderation, true);
			}
			if(is_string($first_products_id)){
				$firsts_products = json_decode($first_products_id, true);
			}
			$productsPondere = [];
			$nbPonderation = array_count_values($ponderation);
			foreach($nbPonderation as $cat_id => $nbclick){
				$nbProductPerPonderation[$cat_id] = $nbclick * 6;
			}
			foreach($nbProductPerPonderation as $cat_id => $nbclick){
				$offsetPondere[$cat_id] = ($offsetParam-1) * $nbclick;
			}
			foreach($nbProductPerPonderation as $cat_id => $nbproducts){
				$productsPondere = array_merge($productsPondere, $this->get_products_by_category_in_elastic($cat_id, $nbproducts, $offsetPondere[$cat_id], $firsts_products));
			}
			$nbDoublons = 0;
			$elasticProducts = $elastic_res['hits']['hits'];
			$productIdsPondere = array_column($productsPondere, '_id');
			$initialCount = count($elasticProducts);
			$elasticProducts = array_filter($elasticProducts, function($product) use ($productIdsPondere) {
				return !in_array($product['_id'], $productIdsPondere);
			});
			$finalCount = count($elasticProducts);
			$nbDoublons = $initialCount - $finalCount;
			$numToRemove = count($productsPondere)-$nbDoublons;
			if ($numToRemove > 0 && count($elasticProducts) > $numToRemove) {
				$keys = array_rand($elasticProducts, $numToRemove);
				if (!is_array($keys)) {
					$keys = [$keys];
				}
				foreach ($keys as $key) {
					unset($elasticProducts[$key]);
				}
			}
			$finalProducts = array_merge($elasticProducts, $productsPondere);
			shuffle($finalProducts);
		
			$elastic_res['hits']['hits'] = $finalProducts;
		}

		return [
			'products' => $elastic_res['hits']['hits'],
			'buckets' => $buckets,
			'count' => $elastic_res['hits']['total']['value'],
			'category_buckets' => $category_buckets
		];
	}

	private function get_products_by_category_in_elastic($category_id, $limit, $offset , $first_products_id = null){
		$hosts = [
			'https://i-o-optimized-deployment-144b81.es.europe-west1.gcp.cloud.es.io:9243',
		];
		$elastic_password = getenv('ELASTIC_PASSWORD');
		$client = ClientBuilder::create()
			->setHosts($hosts)
			->setBasicAuthentication('elastic', $elastic_password)
			->build();
		$params = [
			"index" => $this->general_settings->elastic_index_name,
			"body" => [
				"from" => $offset,
				"size" => $limit,
				"query" => [
					"bool" => [
						"must" => [
							["term" => ["category.keyword" => $category_id]]
						]
					]
				],
				"sort" => [
					"created_at" => [
						"order" => "desc"
					]
				]
			]
		];
		if (!empty($first_products_id) && is_array($first_products_id)) {
			$params['body']['query']['bool']['filter'][] = [
				'bool' => [
					'must_not' => [
						'terms' => ['product_id' => $first_products_id]
					]
				]
			];
		}
	
		$elastic_res = $client->search($params);
		return $elastic_res['hits']['hits'];
	}

	public function get_all_elastic_products_by_category($category_id){
		$hosts = [
			'https://i-o-optimized-deployment-144b81.es.europe-west1.gcp.cloud.es.io:9243',
		];
		$elastic_password = getenv('ELASTIC_PASSWORD');
		$client = 	ClientBuilder::create()
					->setHosts($hosts)
					->setBasicAuthentication('elastic', $elastic_password)
					->build();
		
		$params = [
			"index" => $this->general_settings->elastic_index_name,
			"body"  => [
				"from" => 0,
				"size" => 10000,
				"query" => [
					"bool" => [
						"filter" => []
					]
				],
				"collapse" => [
					"field" => "ref.keyword"
				],
				"aggs" => [
					"facets" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"terms" => [
									"field" => "string_facet.facet_name",
									"size" => "10000"
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								],
							]
						]
					],
					"categories" => [
						"terms" => [
							"field" => "category.keyword"
						]
					],
					"certifications" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Certification"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"marques" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Marque"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"marquages" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Marquage"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					],
					"Pays de marquage" => [
						"nested" => [
							"path" => "string_facet"
						],
						"aggs" => [
							"names" => [
								"filter" => [
									"term" => ["string_facet.facet_name" => "Pays de marquage"]
								],
								"aggs" => [
									"values" => [
										"terms" => [
											"field" => "string_facet.facet_value",
											"size" => "100",
										],
										"aggs" => [
											"unique_product" => [
												"reverse_nested" => new stdClass(),
												"aggs" => [
													"unique_product_cardinality" => [
														"cardinality" => [
															"field" => "ref.keyword"
														]
													]
												]
											]
										]
									]
								]
							]
						]
					]
				]
			]
		];

		$prefix = isset($this->input->get()['search']) ? strtolower(substr($this->input->get()['search'], 0, 2)) : false;
		if ($prefix && in_array($prefix, ['pr', 'pn'])) {
			$params['body']['query'] = [
				"wildcard" => [
					"ref" => [
						"value" => $this->input->get()['search'] . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
		} else if (isset($this->input->get()['search']) && substr($this->input->get()['search'], 0, 1) == ':') {
			$term_to_search = strtoupper(str_replace(':', '', $this->input->get()['search']));
			$params['body']['query']['bool']['must'][] = [
				"wildcard" => [
					"ref_interne.keyword" => [
						"value" => '*' . $term_to_search . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
		} else if (isset($this->input->get()['search']) && strlen($this->input->get()['search']) >= 2) {
			$query_string = $this->input->get()['search'];
			$first_word = explode(' ', trim($query_string))[0];
			$params['body']['query']['bool']['should'][] = [
				"multi_match" => [
					"query" => $query_string,
					"fields" => [
						"title^5",
						"description",
						"custom_fieds^3"
					]
				]
			];
			$params['body']['query']['bool']['should'][] = [
				"wildcard" => [
					"title" => [
						"value" => $first_word . '*',
						"boost" => 1.0,
						"rewrite" => "constant_score"
					]
				]
			];
			$params['body']['query']['bool']['should'][] = [
				"multi_match" => [
					"query" => $first_word,
					"fields" => [
						"title"
					],
					"boost" => 10
				]
			];
		}

		if (isset($this->input->get()['sort'])) {
			$sorting = ($this->input->get()['sort'] == 'lowest_price') ? 'asc' : 'desc';
			$params["body"]["sort"] = [
				"_script" => [
					"type" => "number",
					"script" => [
						"lang" => "painless",
						"source" => "
							if (doc['price'].value == 0) {
								return params.sorting == 'asc' ? Double.POSITIVE_INFINITY : -1;
							} else {
								return params.sorting == 'asc' ? doc['price'].value : -doc['price'].value;
							}",
						"params" => [
							"sorting" => $sorting
						]
					],
					"order" => $sorting == 'asc' ? 'asc' : 'desc'
				]
			];
		} else{
			$params["body"]["sort"] = [
				["fournisseur_id.keyword" => ["order" => "asc"]],
				["created_at" => ["order" => "DESC"]],
				["ref_interne.keyword" => ["order" => "asc"]]
			];
		}

		$filters = [];
		$key_exclude = ['qte_min', 'qte_max', 'p_min', 'p_max', '0', 'sort', 'offset', 'category_id', 'search', 'slug', 'category_ponderation', 'first_products_id' ];
		foreach ($this->input->get() as $key => $val) {
			if (!is_array($val)) {
				$vals = [$val];
			} else {
				$vals = $val;
			}
			foreach ($vals as $val) {
				if (!in_array($key, $key_exclude) && !empty($val)) {
					if ($key !== 'category_ponderation' && $key !== 'first_products_id') { 
						$key = str_replace('filter_coloris', 'Couleur', $key);
						$key = str_replace('_', ' ', $key);
						$key = str_replace('+', ' ', $key);
						$val = str_replace('_', ' ', $val);
						$val = str_replace('+', ' ', $val);
						$params['body']['query']['bool']['filter'][] = [
							"nested" => [
								"path" => "string_facet",
								"query" => [
									"bool" => [
										"filter" => [
											["term" => ["string_facet.facet_name" => $key]],
											["term" => ["string_facet.facet_value" => $val]]
										]
									]
								]
							]
						];
					}
				}
			}
		}

		foreach (['Marque', 'Marquage', 'Certification','Pays de marquage'] as $filter) {
			$values = $this->input->get($filter, TRUE);
			json_encode(['values' => $values]);
			if ($values) {
				// S'assurer que $values est toujours un tableau
				if (!is_array($values)) {
					$values = [$values];
				}
				$params['body']['query']['bool']['filter'][] = [
					"nested" => [
						"path" => "string_facet",
						"query" => [
							"bool" => [
								"must" => [
									["match" => ["string_facet.facet_name" => $filter]],
									["terms" => ["string_facet.facet_value" => $values]]
								]
							]
						]
					]
				];
			}
		}

		if($category_id) {
			$params['body']['query']['bool']['must'][] = [
				"term" => [
					"category" => $category_id
				]
			];
		}
		$params['body']['aggs']['categories'] = [
			"terms" => [
				"field" => "category.keyword"
			]
		];
		$p_min = isset($this->input->get()['p_min']) ? $this->input->get()['p_min'] : 0;
		$p_max = isset($this->input->get()['p_max']) ? $this->input->get()['p_max'] : 0;
		if($p_min > 0) {
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"price" => [
						"gte" => $p_min * 100
					]
				]
			];
		}
		if($p_max > 0) {
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"price" => [
						"lte" => $p_max * 100
					]
				]
			];
		}
		$qte_min = isset($this->input->get()['qte_min']) ? $this->input->get()['qte_min'] : 0;
		$qte_max = isset($this->input->get()['qte_max']) ? $this->input->get()['qte_max'] : 0;
		if($qte_max > 0) {
			$qte_max = $qte_max == 5000 ? 10000 : $qte_max;
			$params['body']['query']['bool']['filter'][] = [
				"range" => [
					"qte" => [
						"lte" => $qte_max
					]
				]
			];
		}
		$elastic_res = $client->search($params);
		
		if(!isset($this->input->get()['sort'])){
			$elastic_res['hits']['hits'] = $this->intercalate_products_by_fournisseur($elastic_res['hits']['hits']);
		}
		
		$current_nb_page = $this->session->userdata('nbPageCategory');
		
		$isReload = $this->session->userdata('categoryPageReload');
		
		if ($isReload === 'true') {
			$offset = 0;
			if($current_nb_page == 1){
				$size = 24;
			}else{
				$size = $current_nb_page*48-24;
			}
		}else{
			$initialSize = 24;
			$additionalSize = 48;
			$offsetParam = isset($this->input->get()['offset']) ? (int)$this->input->get()['offset'] : 0;
			if ($offsetParam == 0) {
				$offset = 0;
			} elseif ($offsetParam == 1) {
				$offset = 24;
			} else {
				$offset = 24 + ($offsetParam - 1) * $additionalSize;
			}
			$size = $offsetParam == 0 ? $initialSize : $additionalSize;
		}
		$elastic_res['hits']['hits'] = array_slice($elastic_res['hits']['hits'], $offset, $size);
		$aggregations = $elastic_res['aggregations'];
		$buckets = [];
		// Process ALL available facets dynamically instead of hardcoded list
		if (isset($aggregations['facets']['names']['buckets'])) {
			foreach ($aggregations['facets']['names']['buckets'] as $facet_bucket) {
				$facet_name = $facet_bucket['key'];
				$buckets[$facet_name] = $facet_bucket['values']['buckets'] ?? [];
			}
		}

		// Process buckets for certifications, brands, markings, and marking countries
		foreach (['certifications', 'marques', 'marquages', 'Pays de marquage'] as $key) {
			$buckets[ucfirst($key)] = $aggregations[$key]['names']['values']['buckets'];
		}
		ksort($buckets);
		ksort($buckets);
		$category_buckets = [];
		if (isset($elastic_res['aggregations']['categories'])) {
			$temp_category_buckets = $elastic_res['aggregations']['categories']['buckets'];
			foreach ($temp_category_buckets as $category_bucket) {
				$category = get_category($category_bucket['key']);
				$category_buckets[$category_bucket['key']] = ['category' => $category, 'count' => $category_bucket['doc_count']];
			}
		}

		return [
			'products' => $elastic_res['hits']['hits'],
			'buckets' => $buckets,
			'count' => $elastic_res['hits']['total']['value'],
			'category_buckets' => $category_buckets
		];
	}

	private function intercalate_products_by_fournisseur($products) {
		// Initialisation des fournisseurs
		$suppliers = [];
		$max_rounds = 0; // Pour calculer le nombre maximum de tours
		
		// Distribution des produits par fournisseur et calcul du max_rounds
		foreach ($products as $product) {
			$supplier_id = $product['_source']['fournisseur_id'];
			if (!isset($suppliers[$supplier_id])) {
				$suppliers[$supplier_id] = [];
			}
			$suppliers[$supplier_id][] = $product;
			$max_rounds = max($max_rounds, count($suppliers[$supplier_id]));
		}
	
		$intercalated_products = [];
		
		// Intercalation des produits
		for ($i = 0; $i < $max_rounds; $i++) {
			foreach ($suppliers as $supplier_products) {
				if (isset($supplier_products[$i])) {
					$intercalated_products[] = $supplier_products[$i];
				}
			}
		}
		
		return $intercalated_products;
	}

	
	public function add_product()
	{
		$data = array(
			'title' => $this->input->post('title', true),
			'product_type' => $this->input->post('product_type', true),
			'listing_type' => $this->input->post('listing_type', true),
			'price' => 0,
			'currency' => "",
			'description' => $this->input->post('description', false),
			'product_condition' => "",
			'country_id' => 0,
			'state_id' => 0,
			'city_id' => 0,
			'address' => "",
			'zip_code' => "",
			'user_id' => user()->id,
			'status' => 0,
			'is_promoted' => 0,
			'promote_start_date' => date('Y-m-d H:i:s'),
			'promote_end_date' => date('Y-m-d H:i:s'),
			'promote_plan' => "none",
			'promote_day' => 0,
			'visibility' => 1,
			'rating' => 0,
			'hit' => 0,
			'demo_url' => "",
			'external_link' => "",
			'files_included' => "",
			'quantity' => 1,
			'shipping_time' => "",
			'shipping_cost_type' => "",
			'shipping_cost' => 0,
			'is_sold' => 0,
			'is_deleted' => 0,
			'is_draft' => 1,
			'is_free_product' => 0,
			'created_at' => date('Y-m-d H:i:s')
		);

		$data["slug"] = str_slug($data["title"]);
		$category_ids = array();
		$post_inputs = $this->input->post();
		foreach ($post_inputs as $key => $value) {
			if (strpos($key, 'category_id_') !== false) {
				$category_ids[] = $value;
			}
		}
		if (empty($data["country_id"])) {
			$data["country_id"] = 0;
		}
		$this->db->insert('products', $data);
		$product_id = $this->db->insert_id();
		foreach ($category_ids as $category_id) {
			$product_category_data = array(
				'product_id' => $product_id,
				'category_id' => $category_id
			);
			$this->db->insert('product_categories', $product_category_data);
		}
		return $product_id;
	}

	//edit product details
	public function edit_product_details($id)
	{
		$id = clean_number($id);
		$product = $this->get_product_by_id($id);
		$data = array(
			'price' => $this->input->post('price', true),
			'currency' => $this->input->post('currency', true),
			'product_condition' => $this->input->post('product_condition', true),
			'country_id' => $this->input->post('country_id', true),
			'state_id' => $this->input->post('state_id', true),
			'city_id' => $this->input->post('city_id', true),
			'address' => $this->input->post('address', true),
			'zip_code' => $this->input->post('zip_code', true),
			'demo_url' => trim($this->input->post('demo_url', true)),
			'external_link' => trim($this->input->post('external_link', true)),
			'files_included' => trim($this->input->post('files_included', true)),
			'quantity' => $this->input->post('quantity', true),
			'shipping_time' => $this->input->post('shipping_time', true),
			'shipping_cost_type' => $this->input->post('shipping_cost_type', true),
			'is_free_product' => $this->input->post('is_free_product', true),
			'is_draft' => 0
		);

		$data["price"] = price_database_format($data["price"]);
		if (empty($data["price"])) {
			$data["price"] = 0;
		}
		if (empty($data["product_condition"])) {
			$data["product_condition"] = "";
		}
		if (empty($data["country_id"])) {
			$data["country_id"] = 0;
		}
		if (empty($data["state_id"])) {
			$data["state_id"] = 0;
		}
		if (empty($data["city_id"])) {
			$data["city_id"] = 0;
		}
		if (empty($data["address"])) {
			$data["address"] = "";
		}
		if (empty($data["zip_code"])) {
			$data["zip_code"] = "";
		}
		if (empty($data["external_link"])) {
			$data["external_link"] = "";
		}
		if (empty($data["quantity"])) {
			$data["quantity"] = 1;
		}
		if (!empty($data["is_free_product"])) {
			$data["is_free_product"] = 1;
		} else {
			$data["is_free_product"] = 0;
		}

		//unset price if bidding system selected
		if ($this->general_settings->bidding_system == 1) {
			$array['price'] = 0;
		}

		if ($this->settings_model->is_shipping_option_require_cost($data["shipping_cost_type"]) == 1) {
			$data["shipping_cost"] = $this->input->post('shipping_cost', true);
			$data["shipping_cost"] = price_database_format($data["shipping_cost"]);
		} else {
			$data["shipping_cost"] = 0;
		}

		if ($this->input->post('submit', true) == 'save_as_draft') {
			$data["is_draft"] = 1;
		} else {
			if ($this->general_settings->approve_before_publishing == 0 || $this->auth_user->role == 'admin') {
				$data["status"] = 1;
			}
		}

		$this->db->where('id', $id);
		return $this->db->update('products', $data);
	}

	//edit product
	public function edit_product($product)
	{
		$data = array(
			'title' => $this->input->post('title', true),
			'product_type' => $this->input->post('product_type', true),
			'listing_type' => $this->input->post('listing_type', true),
			'description' => $this->input->post('description', false),
		);
		$data["slug"] = str_slug($data["title"]);

		 // Set category id
		 $category_ids = array();
		 $post_inputs = $this->input->post();
		 foreach ($post_inputs as $key => $value) {
			 if (strpos($key, 'category_id_') !== false) {
				 $category_ids[] = $value;
			 }
		 }

		if ($product->is_draft != 1) {
			$is_sold = $this->input->post('status_sold', true);
			if ($is_sold == "active") {
				$data["is_sold"] = 0;
			} elseif ($is_sold == "sold") {
				$data["is_sold"] = 1;
			}
			if (is_admin()) {
				$data["visibility"] = $this->input->post('visibility', true);
			}
		}

		 // Update product data
		 $this->db->where('id', $product->id);
		 $this->db->update('products', $data);
	 
		 // Delete previous category associations
		 $this->db->where('product_id', $product->id);
		 $this->db->delete('product_categories');
	 
		 // Insert new category associations
		 foreach ($category_ids as $category_id) {
			 $product_category_data = array(
				 'product_id' => $product->id,
				 'category_id' => $category_id
			 );
			 $this->db->insert('product_categories', $product_category_data);
		 }
	}

	public function get_categoriesId_by_productId($product_id){
		$product_id = clean_number($product_id);
		$category_ids = array();
	
		$this->db->select('category_id');
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('product_categories');
	
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$category_ids[] = $row->category_id;
			}
		}
	
		return $category_ids;
	}

	//update custom fields
	public function update_product_custom_fields($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);
		$category_ids = $this->get_categoriesId_by_productId($product_id);
		if (!empty($product)) {
			if(!empty($category_ids)){
				foreach($category_ids as $category_id){
					$custom_fields = $this->field_model->generate_custom_fields_array($category_id, null);
					if (!empty($custom_fields)) {
						foreach ($custom_fields as $custom_field) {
							//check field values
							$field_values = $this->field_model->get_product_custom_field_values($custom_field->id, $product_id);
							$input_value = $this->input->post('field_' . $custom_field->id, true);
	
							//update custom field values
							if (!empty($field_values)) {
								if ($custom_field->field_type == 'checkbox') {
									$this->update_checkbox_selected_values($custom_field, $field_values, $input_value, $product_id);
								} else {
									$field_value_id = 0;
									if (isset($field_values[0]->id)) {
										$field_value_id = $field_values[0]->id;
									}
									if (!empty($field_value_id)) {
										if ($custom_field->field_type == 'radio_button' || $custom_field->field_type == 'dropdown') {
											$data = array(
												'selected_option_common_id' => $input_value
											);
										} else {
											$data = array(
												'field_value' => $input_value,
											);
										}
										$this->db->where('id', $field_value_id);
										$this->db->update('custom_fields_product', $data);
									}
								}
							} else {
								//add custom field values
								if (!empty($input_value)) {
									if ($custom_field->field_type == 'checkbox') {
										foreach ($input_value as $key => $value) {
											$data = array(
												'field_id' => $custom_field->id,
												'product_id' => $product_id,
												'product_filter_key' => $custom_field->product_filter_key
											);
											$data['field_value'] = '';
											$data['selected_option_common_id'] = $value;
											$this->db->insert('custom_fields_product', $data);
										}
									} else {
										$data = array(
											'field_id' => $custom_field->id,
											'product_id' => $product_id,
											'product_filter_key' => $custom_field->product_filter_key,
										);
										if ($custom_field->field_type == 'radio_button' || $custom_field->field_type == 'dropdown') {
											$data['field_value'] = '';
											$data['selected_option_common_id'] = $input_value;
										} else {
											$data['field_value'] = $input_value;
											$data['selected_option_common_id'] = '';
										}
										$this->db->insert('custom_fields_product', $data);
									}
								}
							}
						}
					}
				}
			}
		}
	}

	//update custom fields
	public function pantacom_update_product_custom_fields($product_id, $custom_fields_option_ids)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);

		if (!empty($product)) {
			// $custom_fields = $this->field_model->generate_custom_fields_array($product->category_id, null);

			$custom_fields_option_ids = explode(";", $custom_fields_option_ids);

			foreach($custom_fields_option_ids as $custom_fields_option_id) {

				$option = $this->field_model->get_field_option($custom_fields_option_id);
				$custom_field = $this->field_model->get_field($option->field_id);

				$data = array(
					'field_id' => $option->field_id,
					'product_id' => $product_id,
					'product_filter_key' => $custom_field->product_filter_key
				);
				$data['field_value'] = '';
				$data['selected_option_common_id'] = $option->common_id;
				$this->db->insert('custom_fields_product', $data);

			}
			return false;

			/*
			if (!empty($custom_fields)) {
				foreach ($custom_fields as $custom_field) {

					$values = explode(";", $datas[$custom_field->odoo_key]);
					$options = $this->field_model->get_field_options($custom_field->id);

					if (!empty($values)) {

							foreach ($values as $key => $value) {

								foreach ($options as  $option) {

									if($option->field_option == $value) {
										$data = array(
											'field_id' => $custom_field->id,
											'product_id' => $product_id,
											'product_filter_key' => $custom_field->product_filter_key
										);
										$data['field_value'] = '';
										$data['selected_option_common_id'] = $option->common_id;
										$this->db->insert('custom_fields_product', $data);
									}
								}


							}

					}
				}
			}
			*/
		}
	}

	public function count_option_for_color($color_name, $category_id)
	{
		return 1;
		// $queryString = "&$field_name=$option_name";
		// $_SERVER["QUERY_STRING"] .= $queryString;

		// preg_match_all('/filter_coloris=([a-z]*)/', $_SERVER["QUERY_STRING"], $matches);
		// $old_color =  $matches[1][0];
		// echo $old_color."<br />";
		// $_SERVER["QUERY_STRING"] = preg_replace('/filter_coloris=([a-z]*)/', 'filter_coloris='.$color_name, $_SERVER["QUERY_STRING"]);
		// echo $_SERVER["QUERY_STRING"]."<br />";

		if(isset($_GET["filter_coloris"])) {
			$old_color = $_GET["filter_coloris"];
		}
		$_GET["filter_coloris"] = $color_name;
		$count = $this->product_model->get_paginated_filtered_products_count($category_id);
		if(isset($old_color)) {
			$_GET["filter_coloris"] = $old_color;
		} else {
			unset($_GET["filter_coloris"]);
		}

		// echo $count;
		// $_SERVER["QUERY_STRING"] = preg_replace('/filter_coloris=([a-z]*)/', 'filter_coloris='.$old_color, $_SERVER["QUERY_STRING"]);
		// echo $_SERVER["QUERY_STRING"]."<br />";
		// die();

		return $count;
	}


	public function count_option_for_fabrication($fab, $category_id)
	{
		return 1;
		if(isset($_GET["fabrication"])) {
			$old_fab = $_GET["fabrication"];
		}
		$_GET["fabrication"] = $fab;

		$count = $this->product_model->get_paginated_filtered_products_count($category_id);
		if(isset($old_fab)) {
			$_GET["fabrication"] = $old_fab;
		} else {
			unset($_GET["fabrication"]);
		}
		return $count;
	}


	public function count_option_for_landing($landing_id, $category_id)
	{
		return 1;
		if(isset($_GET["landing"])) {
			$old_landing = $_GET["landing"];
		}
		$_GET["landing"] = $landing_id;
		$count = $this->product_model->get_paginated_filtered_products_count($category_id);
		if(isset($old_landing)) {
			$_GET["landing"] = $old_landing;
		} else {
			unset($_GET["landing"]);
		}
		return $count;
	}


	//update selected checkbox values
	public function update_checkbox_selected_values($custom_field, $field_values, $input_value, $product_id)
	{
		$product_id = clean_number($product_id);
		if (count($field_values) == count($input_value)) {
			if (!empty($field_values)) {
				$i = 0;
				foreach ($field_values as $item) {
					$data = array(
						'field_id' => $custom_field->id,
						'product_id' => $product_id,
						'product_filter_key' => $custom_field->product_filter_key,
						'field_value' => '',
						'selected_option_common_id' => @$input_value[$i],
					);
					$this->db->where('id', $item->id);
					$this->db->update('custom_fields_product', $data);
					$i++;
				}
			}
		} else {
			//delete old values
			$this->field_model->delete_field_product_values($custom_field->id);
			//add new values
			if (!empty($input_value)) {
				foreach ($input_value as $key => $value) {
					$data = array(
						'field_id' => $custom_field->id,
						'product_id' => $product_id,
						'product_filter_key' => $custom_field->product_filter_key,
						'field_value' => '',
						'selected_option_common_id' => $value,
					);
					$this->db->insert('custom_fields_product', $data);
				}
			}
		}
	}

	//update slug
	public function update_slug($id)
	{
		$id = clean_number($id);
		$product = $this->get_product_by_id($id);

		if (empty($product->slug) || $product->slug == "-") {
			$data = array(
				'slug' => $product->id,
			);
		} else {
			if ($this->general_settings->product_link_structure == "id-slug") {
				$data = array(
					'slug' => $product->id . "-" . $product->slug,
				);
			} else {
				$data = array(
					'slug' => $product->slug . "-" . $product->id,
				);
			}
		}

		if (!empty($this->page_model->check_page_slug_for_product($data["slug"]))) {
			$data["slug"] .= uniqid();
		}

		$this->db->where('id', $id);
		return $this->db->update('products', $data);
	}

	//build query
	public function build_query()
	{
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.banned', 0);
		$this->db->where('products.status', 1);
		$this->db->where('products.visibility', 1);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_sold', 0);
		$this->db->where('products.is_deleted', 0);

		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}

		//default location
		if ($this->default_location_id != 0) {
			$this->db->where('products.country_id', $this->default_location_id);
		}
	}

	//build query unlocated
	public function build_query_unlocated()
	{
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.banned', 0);
		$this->db->where('products.status', 1);
		$this->db->where('products.visibility', 1);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);

		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
	}

	//filter products
	public function filter_products($category_id)
	{
		$category_id = clean_number($category_id);
		$country = clean_number($this->input->get("country", true));
		$state = clean_number($this->input->get("state", true));
		$city = clean_number($this->input->get("city", true));
		$condition = remove_special_characters($this->input->get("condition", true));
		$p_min = remove_special_characters($this->input->get("p_min", true));
		$p_max = remove_special_characters($this->input->get("p_max", true));
		$sort = remove_special_characters($this->input->get("sort", true));
		$search = remove_special_characters(trim($this->input->get('search', true)));
		$coloris = remove_special_characters($this->input->get('filter_coloris', true));
		$fabrication = remove_special_characters(str_replace('-', '_', $this->input->get("fabrication", true)));
		$landing_id = remove_special_characters($this->input->get("landing", true));

		//check if custom filters selected
		$custom_filters = array();
		$session_custom_filters = get_sess_product_filters();
		$query_string_filters = get_filters_query_string_array();

		// echo "<pre>";
		// var_dump($session_custom_filters);
		// var_dump($query_string_filters);

		$query_string_filters_new = [];
		foreach($query_string_filters as $key => $value) {
			$key = str_replace('_', ' ', $key);
			$query_string_filters_new[$key] = $value;
		}
		$query_string_filters = $query_string_filters_new;
		// var_dump($query_string_filters);

		$array_queries = array();
		if (!empty($session_custom_filters)) {
			foreach ($session_custom_filters as $filter) {
				if (isset($query_string_filters[$filter->product_filter_key])) {
					$item = new stdClass();
					$item->product_filter_key = $filter->product_filter_key;
					$item->product_filter_value = @$query_string_filters[$filter->product_filter_key];
					array_push($custom_filters, $item);
				}
			}
		}
		// var_dump($custom_filters);
		//

		if (!empty($custom_filters)) {
			foreach ($custom_filters as $filter) {
				if (!empty($filter)) {
					$filter->product_filter_key = remove_special_characters($filter->product_filter_key);
					$filter->product_filter_value = $filter->product_filter_value; //remove_special_characters();  manage "/" like roller/gel
					$this->db->join('custom_fields_options', 'custom_fields_options.common_id = custom_fields_product.selected_option_common_id');
					$this->db->select('product_id');
					$this->db->where('custom_fields_product.product_filter_key', $filter->product_filter_key);
					$this->db->where('custom_fields_options.field_option', $filter->product_filter_value);
					$this->db->from('custom_fields_product');
					$array_queries[] = $this->db->get_compiled_select();

					// var_dump($array_queries);

					$this->db->reset_query();
				}
			}
			$this->build_query();
			foreach ($array_queries as $query) {
				$this->db->where("products.id IN ($query)", NULL, FALSE);
			}
		} else {
			$this->build_query();
		}

		// die();


		//add protuct filter options
		if (!empty($category_id)) {
			$category_tree_ids = $this->category_model->get_category_tree_ids_string($category_id);
			if (!empty($category_tree_ids)) {
				$this->db->join('product_categories', 'products.id = product_categories.product_id');
            	$this->db->where("product_categories.category_id IN ($category_tree_ids)", NULL, FALSE);
				// $this->db->order_by('products.is_promoted', 'DESC');
			}
		}
		if (!empty($country)) {
			$this->db->where('products.country_id', $country);
		}
		if (!empty($state)) {
			$this->db->where('products.state_id', $state);
		}
		if (!empty($city)) {
			$this->db->where('products.city_id', $city);
		}
		if (!empty($condition)) {
			$this->db->where('products.product_condition', $condition);
		}
		if ($p_min != "" && $p_min != "0") {
			$p_min = intval($p_min);
			$this->db->where('products.price >=', intval($p_min * 100));
		}
		if ($p_max != "" && $p_max != "0") {
			$p_max = intval($p_max);
			$this->db->where('products.price <=', intval($p_max * 100));
		}

		$isFulltextSearch = false;
		if ($search != "") {

			if(strpos($search, 'PR') === 0 || strpos($search, 'PN') === 0) {

				$this->db->group_start();
				$this->db->like('products.x_studio_rfrence_web', $search);
				$this->db->group_end();

			} elseif(strpos($search, ':') === 0 && $this->auth_check) {
				$search = substr($search, 1);
				$this->db->group_start();
				$this->db->like('products.x_studio_rfrence_pantacom', $search);
				$this->db->group_end();

			} else {

				$isFulltextSearch = true;

				$words = explode(' ', $search);
				// $first_word = $words[0] . '* ';
				$search = [];
				foreach($words as $word) {
					$word = strtolower($word);
					// echo $word; die();
					if(strlen(trim($word)) > 2) {
						$search[] = trim($word).'* ';
					}
					if(in_array($word, ['it', 'uv', 'cl', 'ml', 'dy', 'a6', 'a5', 'a4', 'a3'])) {
						$search[] = trim($word);
					}
				}
				$search = implode(' ', $search);

				$search = str_replace(
		        array('à','á','â','ã','ä','å','ç','è','é','ê','ë','ì',
		        'í','î','ï','ñ','ò','ó','ô','õ','ö','ø','ù','ú',
		        'û','ü','ý','ÿ','À','Á','Â','Ã','Ä','Ç','È','É',
		        'Ê','Ë','Ì','Í','Î','Ï','Ñ','Ò','Ó','Ô','Õ','Ö',
		        'Ù','Ú','Û','Ü','Ý'),
		        array('a','a','a','a','a','a','c','e','e','e','e','i',
		        'i','i','i','n','o','o','o','o','o','o','u','u',
		        'u','u','y','y','A','A','A','A','A','C','E','E',
		        'E','E','I','I','I','I','N','O','O','O','O','O',
		        'U','U','U','U','Y'),
		        $search
		    );

				// $this->db->select("MATCH (title_search) AGAINST ('$first_word' IN BOOLEAN MODE) as first_word_title_relevance");
				$this->db->select("MATCH (title_search) AGAINST ('$search' IN BOOLEAN MODE) as title_relevance"); // IN BOOLEAN MODE
				$this->db->select("MATCH (title_search, description_search) AGAINST ('$search' IN BOOLEAN MODE) as title_description_relevance");

				$this->db->where("MATCH (title_search, description_search) AGAINST ('$search')"); // Remove score zéro
				// $this->db->order_by('title_relevance DESC, title_description_relevance DESC');

				$this->db->order_by('(title_relevance * 10 + title_description_relevance) DESC');
				$this->db->order_by('title_relevance DESC');


				// $this->db->order_by('( first_word_title_relevance * 10 + title_relevance * 7 + title_description_relevance) DESC');

			}

		}

		if($fabrication != "") {
			$this->db->where('products.'.$fabrication, 1);
		}

		if($coloris != "") {
			$this->db->where('products.color_'.$coloris, 1);
		}

		if($landing_id != "") {

			$query = $this->db->query("SELECT products FROM landings WHERE id = " . $landing_id);
			$refs = $query->row();

			// if(!empty($refs->products)) {

				$refs = explode(", ", $refs->products);
				$refs = implode("', '", $refs);

				$this->db->where("products.x_studio_rfrence_web IN ('" . $refs . "')", NULL, FALSE);
			// }
		}
		//sort products
		if (!empty($sort) && $sort == "lowest_price") {
			// Les produits avec prix "sur-devis" devraient être à la fin
			$this->db->order_by("CASE WHEN products.price = 0.0000 THEN 1 ELSE 0 END, products.price ASC", NULL, FALSE);
		} elseif (!empty($sort) && $sort == "highest_price") {
			// Les produits avec prix "sur-devis" devraient être en premier
			$this->db->order_by("CASE WHEN products.price = 0.0000 THEN 0 ELSE 1 END, products.price DESC", NULL, FALSE);
		} else {
			if (!$isFulltextSearch) {
				$this->db->order_by('order_display');
			}
		}
	}

	//search products (AJAX search)
	public function search_products($search)
	{
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$search = remove_special_characters($search);
		$this->build_query();
		$this->db->like('products.title', $search);
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$this->db->order_by('products.is_promoted', 'DESC');
		$this->db->limit(8);
		$query = $this->db->get('products');
		return $query->result();
	}


	// get product colors
	public function get_all_family_color()
	{
		$this->db->select('family')->distinct();
		$query = $this->db->get('product_colors');
		return $query->result();
	}

	// get product colors
	public function get_family_colors($family_color)
	{
		$this->db->where('family', $family_color);
		$query = $this->db->get('product_colors');
		return $query->result();
	}


	// get product colors
	public function get_product_colors()
	{
		// $this->build_query();
		$query = $this->db->get('product_colors');
		return $query->result();
	}

	public function get_color_datas($id)
	{
		// $this->build_query();
		$this->db->where('id', $id);
		$query = $this->db->get('product_colors');
		return $query->row();
	}

	public function get_encre_datas($id)
	{
		// $this->build_query();
		$this->db->where('id', $id);
		$query = $this->db->get('product_colors_encre');
		return $query->row();
	}


	//get products
	public function get_products()
	{
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->build_query();
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//get limited products
	public function get_products_limited($limit)
	{
		$limit = clean_number($limit);
		$this->build_query();
		$this->db->order_by('products.created_at', 'DESC');
		$this->db->limit($limit);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get promoted products
	public function get_promoted_products()
	{
		$key = "promoted_products";
		if ($this->default_location_id != 0) {
			$key = "promoted_products_location_" . $this->default_location_id;
		}
		$promoted_products = get_cached_data($key);
		if (empty($promoted_products)) {
			$this->build_query();
			$this->db->where('products.is_promoted', 1);
			$this->db->order_by('products.created_at', 'DESC');
			$query = $this->db->get('products');
			$promoted_products = $query->result();
		}
		return $promoted_products;
	}

	//get promoted products limited
	public function get_promoted_products_limited($limit)
	{
		$limit = clean_number($limit);
		$this->build_query();
		$this->db->where('products.is_promoted', 1);
		$this->db->limit($limit);
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//get promoted products count
	public function get_promoted_products_count()
	{
		$products = $this->get_promoted_products();
		if (!empty($products)) {
			return count($products);
		}
		return 0;
	}

	//check promoted products
	public function check_promoted_products()
	{
		$products = $this->get_promoted_products();
		if (!empty($products)) {
			foreach ($products as $item) {
				if (date_difference($item->promote_end_date, date('Y-m-d H:i:s')) < 1) {
					$data = array(
						'is_promoted' => 0,
					);
					$this->db->where('id', $item->id);
					$this->db->update('products', $data);
				}
			}
		}
	}

	//get paginated filtered products
	public function get_paginated_filtered_products($category_id, $per_page, $offset)
	{
		// Joindre la table de jointure pour filtrer par category_id
		$this->db->join('product_categories', 'products.id = product_categories.product_id');
		// Filtrer les produits par category_id
		$this->db->where('product_categories.category_id', $category_id);
		// Appliquer la limite pour la pagination
		$this->db->limit($per_page, $offset);
		// Exécuter la requête sur la table 'products'
		$query = $this->db->get('products');
		// Retourner les résultats
		return $query->result();
	}

	//get paginated filtered products
	public function get_paginated_filtered_products_for_suggest()
	{
		// $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->filter_products(null);
		
		$query = $this->db->get('products');
		return $query->result();
	}

	//get paginated filtered products count
	public function get_paginated_filtered_products_count($category_id)
	{
		return 1;
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->filter_products($category_id);
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get products count by category
	public function get_products_count_by_category($category_id)
	{
		return 1;
		$category_id = clean_number($category_id);
		$this->db->join('product_categories', 'products.id = product_categories.product_id');
		$this->db->where("product_categories.category_id IN (" . $category_id . ")");
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//	Get product fab vignettes
	public function get_product_fabs($product_id)
	{
		 // Sélection des informations de fabrication
		 $this->db->select('fabrication.name'); // Sélection de toutes les colonnes de la table fabrication
		 $this->db->join('fabrication', 'product_fabrications.fabrication_id = fabrication.id', 'left');
		 $this->db->where('product_fabrications.product_id', $product_id);
		 // Exécution de la requête
		 $query = $this->db->get('product_fabrications');
		 // Récupération et retour des résultats
		 return $query->result();
	}

	//get products fabrication
	public function get_products_fabrication($type, $per_page, $offset)
	{
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->db->where('products.'.$type, 1);
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$this->db->order_by('order_display');
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get products fabrication count
	public function get_products_fabrication_count($type)
	{
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->db->where('products.'.$type, 1);
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get related products
	public function get_related_products($product)
	{
		$categories = $this->get_categoriesId_by_productId($product->id);
		$rows_2 = array();
		$tempRows = array(); 

		$this->db->join('product_categories', 'products.id = product_categories.product_id');
		$this->db->where('products.id !=', $product->id);
		$this->db->where_in('product_categories.category_id', $categories); 
		$this->db->group_by("products.x_studio_rfrence_pantacom");
		$this->db->limit(20);
		$this->db->order_by('rand()');
		$query = $this->db->get('products');
		$rows = $query->result_array();

		$tempRows = array_merge($tempRows, $rows);

		if (count($rows) < 20){
			foreach ($categories as $category) {
				$category = get_category($category);
				if (empty($category)) {
					continue; 
				}
				if ($category->parent_id != 0) {
					$category = get_category($category->parent_id);
				}
				if (empty($category)) {
					continue;
				}

				$category_tree_ids = $this->category_model->get_category_tree_ids_string($category->id);

				if (!empty($category_tree_ids)) {
					$this->build_query();
					$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
					$this->db->join('product_categories', 'products.id = product_categories.product_id');
					$this->db->where("product_categories.category_id IN (" . $category_tree_ids . ")", NULL, FALSE);
					$this->db->where('products.id !=', $product->id);
					$this->db->group_by("products.x_studio_rfrence_pantacom");
					$this->db->limit(20);
					$this->db->order_by('rand()');
					$query = $this->db->get('products');
					$rows_2 = $query->result_array();

					if (!empty($rows_2)) {
						$tempRows = array_merge($tempRows, $rows_2);
					}
				}
			}
		}
	return $tempRows;
	}




	//get user products
	public function get_user_products($user_slug, $limit, $product_id)
	{
		$limit = clean_number($limit);
		$product_id = clean_number($product_id);
		$this->build_query_unlocated();
		$this->db->where('users.slug', $user_slug);
		$this->db->where('products.id !=', $product_id);
		$this->db->limit($limit);
		// $this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//get paginated user products
	public function get_paginated_user_products($user_slug, $per_page, $offset)
	{
		$this->build_query_unlocated();
		$this->db->where('users.slug', $user_slug);
		$this->db->limit($per_page, $offset);
		// $this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//get user products count
	public function get_user_products_count($user_slug)
	{
		$user = $this->auth_model->get_user_by_slug($user_slug);
		if (empty($user)) {
			return 0;
		}
		$this->build_query_unlocated();
		$this->db->where('users.slug', $user_slug);
		// $this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get paginated user pending products
	public function get_paginated_user_pending_products($user_id, $per_page, $offset)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('products.status', 0);
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get user pending products count
	public function get_user_pending_products_count($user_id)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('products.status', 0);
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get user drafts count
	public function get_user_drafts_count($user_id)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.id', $user_id);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->where('products.is_draft', 1);
		$this->db->where('products.is_deleted', 0);
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get paginated drafts
	public function get_paginated_user_drafts($user_id, $per_page, $offset)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 1);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get user hidden products count
	public function get_user_hidden_products_count($user_id)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('products.visibility', 0);
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->num_rows();
	}

	//get paginated user hidden products
	public function get_paginated_user_hidden_products($user_id, $per_page, $offset)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('products.visibility', 0);
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get user favorited products
	public function get_user_favorited_products($user_id, $per_page, $offset)
	{
		$user_id = clean_number($user_id);
		$this->build_query_unlocated();
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->db->join('favorites', 'products.x_studio_rfrence_pantacom = favorites.x_studio_rfrence_pantacom');
		$this->db->select('products.*');
		$this->db->where('favorites.user_id', $user_id);
		$this->db->order_by('order_display');
		$this->db->group_by("favorites.x_studio_rfrence_pantacom");
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('products');
		return $query->result();
	}

	//get user favorited products count
	public function get_user_favorited_products_count($user_id)
	{
		$user_id = clean_number($user_id);
		$this->build_query_unlocated();
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->db->join('favorites', 'products.x_studio_rfrence_pantacom = favorites.x_studio_rfrence_pantacom');
		$this->db->select('products.*');
		$this->db->where('favorites.user_id', $user_id);
		$this->db->group_by("favorites.x_studio_rfrence_pantacom");
		$query = $this->db->get('products');
		return $query->num_rows();
	}


	//get all products
	public function get_all_products()
	{
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		// $this->db->select('products.*');
		$this->db->group_by("x_studio_rfrence_pantacom");
		$query = $this->db->get('products');
		return $query->result();
	}



	//get user downloads count
	public function get_user_downloads_count($user_id)
	{
		$user_id = clean_number($user_id);
		$this->db->where('buyer_id', $user_id);
		$query = $this->db->get('digital_sales');
		return $query->num_rows();
	}




	//get paginated downloads
	public function get_paginated_user_downloads($user_id, $per_page, $offset)
	{
		$user_id = clean_number($user_id);
		$this->db->where('buyer_id', $user_id);
		$this->db->order_by('purchase_date', 'DESC');
		$this->db->limit($per_page, $offset);
		$query = $this->db->get('digital_sales');
		return $query->result();
	}

	//get digital sale
	public function get_digital_sale($sale_id)
	{
		$sale_id = clean_number($sale_id);
		$this->db->where('id', $sale_id);
		$query = $this->db->get('digital_sales');
		return $query->row();
	}

	//get digital sale by buyer id
	public function get_digital_sale_by_buyer_id($buyer_id, $product_id)
	{
		$buyer_id = clean_number($buyer_id);
		$product_id = clean_number($product_id);
		$this->db->where('buyer_id', $buyer_id);
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('digital_sales');
		return $query->row();
	}

	//get digital sale by order id
	public function get_digital_sale_by_order_id($buyer_id, $product_id, $order_id)
	{
		$buyer_id = clean_number($buyer_id);
		$product_id = clean_number($product_id);
		$order_id = clean_number($order_id);
		$this->db->where('buyer_id', $buyer_id);
		$this->db->where('product_id', $product_id);
		$this->db->where('order_id', $order_id);
		$query = $this->db->get('digital_sales');
		return $query->row();
	}


	//get product by reference
	public function get_product_by_ref($ref)
	{
		$this->db->where('x_studio_rfrence_web', $ref);
		$query = $this->db->get('products');
		return $query->row();
	}
	
	public function get_product_detail_by_list_id($list)
	{
		// Vérifiez que la liste n'est pas vide et est un tableau
		if (empty($list) || !is_array($list)) {
			return [];
		}
		$order_ids = implode(',', $this->db->escape($list));
		$this->db->select('id, slug, title, description, price, currency, x_studio_rfrence_pantacom, x_studio_rfrence_web, landing, colors, pays_de_marquage, x_studio_qts_minimales_de_commandes, fournisseur_id, created_at');
		$this->db->where_in('id', $list);
		$this->db->order_by("FIELD(id, $order_ids)", '', false);
		$query = $this->db->get('products');
		return $query->result();
	}

	public function addProductsToLandings($landings){
		foreach($landings as $landing){
			if($landing->landing_type == "marque"){
				// Aller chercher l'id de la marque dans la table marque_fournisseur où le $landing->slug == à la colonne name.
				$this->db->select('id');
				$this->db->where('name', $landing->slug);
				$marqueQuery = $this->db->get('marque_fournisseur');
				$marqueId = $marqueQuery->row()->id;
				if ($marqueId) {
					// Aller chercher tous les id de produits dans la table products où l'id de marque_fournisseur == products.marque_fournisseur_id
					$this->db->select('id');
					$this->db->where('marque_fournisseur_id', $marqueId);
					$productQuery = $this->db->get('products');
					$products = $productQuery->result();
					// Ajouter ces combinaisons ($landing->id / productId) dans la table landings_products (landing_id et product_id)
					foreach ($products as $product) {
						$data = [
							'landing_id' => $landing->id,
							'product_id' => $product->id
						];
						$this->db->insert('landings_products', $data);
					}
				}
			}
			elseif($landing->landing_type == "certification"){
				// Aller chercher l'id de la certification dans la table certification où le $landing->slug == à la colonne name.
				$this->db->select('id');
				$this->db->where('name', $landing->slug);
				$certificationQuery = $this->db->get('certification');
				$certificationId = $certificationQuery->row()->id;
				if ($certificationId) {
					// Aller chercher tous les id de produits dans la table certif_products lié à l'id de la certification où l'id de certification == certif_products.certif_id
					$this->db->select('product_id');
					$this->db->where('certif_id', $certificationId);
					$productQuery = $this->db->get('certif_products');
					$products = $productQuery->result();
					// Ajouter ces combinaisons ($landing->id / productId) dans la table landings_products (landing_id et product_id)
					foreach ($products as $product) {
						$data = [
							'landing_id' => $landing->id,
							'product_id' => $product->product_id
						];
						$this->db->insert('landings_products', $data);
					}
				}
			}
			elseif($landing->landing_type == "fabrication"){
				// Aller chercher l'id de la fabrication dans la table fabrication où le $landing->slug == à la colonne name.
				$this->db->select('id');
				$this->db->where('name', $landing->slug);
				$fabricationQuery = $this->db->get('fabrication');
				$fabricationId = $fabricationQuery->row()->id;
				if ($fabricationId) {
					// Aller chercher tous les id de produits dans la table product_fabrications lié à l'id de la fabrication où l'id de fabrication == product_fabrications.fabrication_id
					$this->db->select('product_id');
					$this->db->where('fabrication_id', $fabricationId);
					$productQuery = $this->db->get('product_fabrications');
					$products = $productQuery->result();
					// Ajouter ces combinaisons ($landing->id / productId) dans la table landings_products (landing_id et product_id)
					foreach ($products as $product) {
						$data = [
							'landing_id' => $landing->id,
							'product_id' => $product->product_id
						];
						$this->db->insert('landings_products', $data);
					}
				}
			}
			elseif($landing->landing_type == "marquage") {
				$pays = str_replace('marquage_', '', $landing->slug);
				// Rechercher tous les ID de produits dans la table products où pays_de_marquage == $pays
				$this->db->select('id');
				$this->db->where('pays_de_marquage', $pays);
				$productQuery = $this->db->get('products');
				$products = $productQuery->result();
				// Ajouter ces combinaisons ($landing->id / productId) dans la table landings_products (landing_id et product_id)
				foreach ($products as $product) {
					$data = [
						'landing_id' => $landing->id,
						'product_id' => $product->id
					];
					$this->db->insert('landings_products', $data);
				}
			}			
		}
	}	

	public function get_product_by_landing_id($landing_id) {
		$this->db->select('id, fournisseur_id');
		$this->db->from('products');
		$this->db->join('landings_products', 'landings_products.product_id = products.id');
		$this->db->where('landings_products.landing_id', $landing_id);
		$this->db->order_by('products.fournisseur_id', 'ASC');
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$products = $query->result();
			$groupedProducts = [];
			foreach ($products as $product) {
				$groupedFournisseur[$product->fournisseur_id][] = $product->id;
			}
			$sortedProducts = [];
			$levelProducts = [];
			$maxCount = max(array_map('count', $groupedFournisseur));
			for ($i = 0; $i < $maxCount; $i++) {
				foreach ($groupedFournisseur as $products) {
					if (isset($products[$i])) {
						$levelProducts[$i][] = $products[$i];
					}
				}
			}
			foreach ($levelProducts as &$level) {
				shuffle($level);
				foreach ($level as $product) {
					$sortedProducts[] = $product;
				}
			}
			return $sortedProducts;
		} else {
			return [];
		}
	}

	public function get_rfrence_pantacom_by_product_id($product_id) {
		$this->db->select('x_studio_rfrence_pantacom');
		$this->db->where('id', $product_id);
		$query = $this->db->get('products');
		return $query->row()->x_studio_rfrence_pantacom;
	}

	public function getCategoriesByLandingId($landing_id) {
		$this->db->select('categories.*');
		$this->db->from('landings_categories');
		$this->db->join('categories', 'landings_categories.category_id = categories.id');
		$this->db->where('landings_categories.landing_id', $landing_id);
		$this->db->order_by('landings_categories.rank_category_in_landing', 'ASC');
		$query = $this->db->get();
		
		return $query->result();
	}

	public function get_product_by_marquage_id($id, $offset = 1) {
		// 1. Récupération des IDs de produits liés au marquage
		$this->db->select('product_id');
		$this->db->where('marquage_id', $id);
		$query = $this->db->get('marquage_product');
		$product_ids = $query->result_array();
		// 2. Extraction des produits correspondants de la table products
		if (!empty($product_ids)) {
			$this->db->where_in('id', array_column($product_ids, 'product_id'));
			if ($offset == 1) {
				$this->db->limit(4); // récupère les 4 premiers produits
			} else {
				$start_index = 4 + ($offset - 2) * 24;
				$this->db->limit(24, $start_index); // récupère les produits suivants par tranches de 24
			}
			$query = $this->db->get('products');
			return $query->result();
		} else {
			return [];
		}
	}
	
	public function get_total_products_by_marquage_id($id){
		 // Sélectionnez les IDs de produits liés au marquage
		 $this->db->select('product_id');
		 $this->db->where('marquage_id', $id);
		 $query = $this->db->get('marquage_product');
	 
		 // Retournez le nombre de résultats
		 return $query->num_rows();
	}

	//get product by internal reference
	public function get_product_by_ref_and_cat($ref, $public_categ_id)
	{
		$this->db->where('x_studio_rfrence_pantacom', $ref);
		$this->db->where('category_id', $public_categ_id);
		$query = $this->db->get('products');
		return $query->row();
	}

	//get product by id
	public function get_product_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('products');
		return $query->row();
	}



	//get available product
	public function get_available_product($id)
	{
		$id = clean_number($id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.banned', 0);
		$this->db->where('products.status', 1);
		$this->db->where('products.visibility', 1);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_sold', 0);
		$this->db->where('products.is_deleted', 0);
		$this->db->where('products.id', $id);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$query = $this->db->get('products');
		return $query->row();
	}
	//a check
	//get product by slug
	public function get_product_by_slug($slug)
	{
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->join('product_categories', 'products.id = product_categories.product_id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug, GROUP_CONCAT(DISTINCT product_categories.category_id SEPARATOR ", ") as category_ids');
		$this->db->where('users.banned', 0);
		$this->db->where('products.slug', $slug);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->group_by('products.id');
		$query = $this->db->get('products');
		$result = $query->row();
		
		if ($result) {
			$category_ids = explode(',', $result->category_ids);
			$result->category_ids = $category_ids;
		}
		return $result;

	}

	//is product favorited by admin and then, get admin
	public function is_product_in_favorites_admins($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);
		$this->db->where('x_studio_rfrence_pantacom', $product->x_studio_rfrence_pantacom);
		$this->db->where_in('user_id', [2, 4]);

		$query = $this->db->get('favorites');
		if (!empty($query->row())) {
			return $query->row();
		}

		return false;
	}

	//is product favorited
	public function is_product_in_favorites($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);

		if ($this->auth_check) {
			$this->db->where('user_id', $this->auth_user->id);
			$this->db->where('x_studio_rfrence_pantacom', $product->x_studio_rfrence_pantacom);
			$query = $this->db->get('favorites');
			if (!empty($query->row())) {
				return true;
			}
		}
		return false;
	}

	//get product favorited count
	public function get_product_favorited_count($product_id)
	{
		$product_id = clean_number($product_id);
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('favorites');
		return $query->num_rows();
	}

	//add remove favorites
	public function add_remove_favorites($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);
		if ($this->auth_check) {
			if ($this->is_product_in_favorites($product_id)) {
				$this->db->where('user_id', $this->auth_user->id);
				$this->db->where('x_studio_rfrence_pantacom', $product->x_studio_rfrence_pantacom);
				$this->db->delete('favorites');
			} else {
				$data = array(
					'user_id' => $this->auth_user->id,
					'x_studio_rfrence_pantacom' => $product->x_studio_rfrence_pantacom
				);
				$this->db->insert('favorites', $data);
			}
		}
	}

	//increase product hit
	public function increase_product_hit($product)
	{
		if (!empty($product)):
			if (!isset($_COOKIE['modesy_product_' . $product->id])) :
				//increase hit
				setcookie("modesy_product_" . $product->id, '1', time() + (86400 * 300), "/");
				$data = array(
					'hit' => $product->hit + 1
				);

				$this->db->where('id', $product->id);
				$this->db->update('products', $data);

			endif;
		endif;
	}

	//get rss products by category
	public function get_rss_products_by_category($category_id)
	{
		$category_id = clean_number($category_id);
		$category_tree_ids = $this->category_model->get_category_tree_ids_string($category_id);
		if (empty($category_tree_ids)) {
			return array();
		}
		
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->join('product_categories', 'products.id = product_categories.product_id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.banned', 0);
		$this->db->where('products.status', 1);
		$this->db->where('products.visibility', 1);
		$this->db->where_in('product_categories.category_id', $category_tree_ids);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_sold', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//get rss products by user
	public function get_rss_products_by_user($user_id)
	{
		$user_id = clean_number($user_id);
		$this->db->join('users', 'products.user_id = users.id');
		$this->db->select('products.*, users.username as user_username, users.shop_name as shop_name, users.role as user_role, users.slug as user_slug');
		$this->db->where('users.banned', 0);
		$this->db->where('products.status', 1);
		$this->db->where('products.visibility', 1);
		$this->db->where('users.id', $user_id);
		$this->db->where('products.is_draft', 0);
		$this->db->where('products.is_sold', 0);
		$this->db->where('products.is_deleted', 0);
		if ($this->general_settings->vendor_verification_system == 1) {
			$this->db->where('users.role !=', 'member');
		}
		$this->db->order_by('products.created_at', 'DESC');
		$query = $this->db->get('products');
		return $query->result();
	}

	//set product as sold
	public function set_product_as_sold($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);
		if (!empty($product)) {
			if (user()->id == $product->user_id) {
				if ($product->is_sold == 1) {
					$data = array(
						'is_sold' => 0
					);
				} else {
					$data = array(
						'is_sold' => 1
					);
				}
				$this->db->where('id', $product_id);
				return $this->db->update('products', $data);
			}
		}
		return false;
	}


	//delete product
	public function delete_product($product_id)
	{
		$product_id = clean_number($product_id);
		$product = $this->get_product_by_id($product_id);
		if (!empty($product)) {
			$data = array(
				'is_deleted' => 1
			);
			$this->db->where('id', $product_id);
			return $this->db->update('products', $data);
		}
		return false;
	}


	//remove product
	public function remove_product($product_id)
	{
		$this->db->where('id', $product_id);
  	return $this->db->delete('products');
	}

	/*
	*------------------------------------------------------------------------------------------
	* LICENSE KEYS
	*------------------------------------------------------------------------------------------
	*/

	//add license keys
	public function add_license_keys($product_id)
	{
		$license_keys = trim($this->input->post('license_keys', true));
		$allow_duplicate = $this->input->post('allow_duplicate', true);

		$license_keys_array = explode(",", $license_keys);
		if (!empty($license_keys_array)) {
			foreach ($license_keys_array as $license_key) {
				$license_key = trim($license_key);
				if (!empty($license_key)) {

					//check duplicate
					$add_key = true;
					if (empty($allow_duplicate)) {
						$row = $this->check_license_key($product_id, $license_key);
						if (!empty($row)) {
							$add_key = false;
						}
					}

					//add license key
					if ($add_key == true) {
						$data = array(
							'product_id' => $product_id,
							'license_key' => trim($license_key),
							'is_used' => 0
						);
						$this->db->insert('product_license_keys', $data);
					}

				}
			}
		}
	}

	//get license keys
	public function get_license_keys($product_id)
	{
		$product_id = clean_number($product_id);
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('product_license_keys');
		return $query->result();
	}

	//get license key
	public function get_license_key($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('product_license_keys');
		return $query->row();
	}

	//get unused license key
	public function get_unused_license_key($product_id)
	{
		$product_id = clean_number($product_id);
		$this->db->where('product_id', $product_id);
		$this->db->where('is_used', 0);
		$query = $this->db->get('product_license_keys');
		return $query->row();
	}

	//check license key
	public function check_license_key($product_id, $license_key)
	{
		$product_id = clean_number($product_id);
		$this->db->where('license_key', $license_key);
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('product_license_keys');
		return $query->row();
	}

	//set license key used
	public function set_license_key_used($id)
	{
		$id = clean_number($id);
		$data = array(
			'is_used' => 1
		);
		$this->db->where('id', $id);
		$this->db->update('product_license_keys', $data);
	}

	//delete license key
	public function delete_license_key($id)
	{
		$id = clean_number($id);
		$license_key = $this->get_license_key($id);
		if (!empty($license_key)) {
			$this->db->where('id', $id);
			return $this->db->delete('product_license_keys');
		}
		return false;
	}
	//incrementation du click_count
	public function up_click_count($product_id){
		// Vérifier d'abord si le product_id existe dans la table product_count
		$this->db->select('product_id');
		$this->db->where('product_id', $product_id);
		$query = $this->db->get('product_count');
	
		// Si le product_id n'existe pas, insérer une nouvelle ligne avec product_id
		if ($query->num_rows() == 0) {
			$this->db->insert('product_count', ['product_id' => $product_id, 'click_count' => 1]);
		} else {
			// Si le product_id existe, mettre à jour click_count
			$this->db->set('click_count', 'click_count + 1', FALSE);
			$this->db->where('product_id', $product_id);
			$this->db->update('product_count');
		}
	}

	public function input_fournisseur_values()
	{
		$data = array(
			'name' => $this->input->post('name', true),
			'url' => $this->input->post('url', false),
			'title' => $this->input->post('title', true),
			'description' => $this->input->post('description', true),
			'keywords' => $this->input->post('keywords', true),
			'cluster' => $this->input->post('cluster', true),
			'fournisseur_content' => $this->input->post('fournisseur_content', false),
			'products_url' => $this->input->post('products_url', false)
		);
		return $data;
	}

	//update marquage
	public function update_fournisseur($id)
	{
		//set values
		$data = $this->input_fournisseur_values();
		$data['products_url'] = '/fp'.'/'. $data['cluster'];
		$item = $this->get_fournisseur_by_id($id);
		if (!empty($item)) {
			$this->db->where('fournisseur_id', $id);
			return $this->db->update('fournisseur', $data);
		}
	}

	public function deletionUselessFournisseur() {
		// Sélectionner les IDs des fournisseurs sans produits associés
		$this->db->select('fournisseur.fournisseur_id');
		$this->db->from('fournisseur');
		$this->db->join('products', 'fournisseur.fournisseur_id = products.fournisseur_id', 'left');
		$this->db->where('products.fournisseur_id IS NULL');
		$query = $this->db->get();
	
		if ($query->num_rows() > 0) {
			$fournisseurIds = array_map(function($item) {
				return $item['fournisseur_id'];
			}, $query->result_array());
	
			// Supprimer ces fournisseurs en utilisant la méthode where_in de CodeIgniter
			$this->db->where_in('fournisseur_id', $fournisseurIds);
			$this->db->delete('fournisseur');
		}
	}
	

	public function get_fournisseurs(){
		$this->db->select('*');
		$this->db->from('fournisseur');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_fournisseur_by_id($id){
		$id = clean_number($id);
		$this->db->where('fournisseur_id', $id);
		$query = $this->db->get('fournisseur');
		return $query->row();
	}

	public function created_productFournisseur($fournisseurId, $clusterId){
		$data = array(
			'title' => null,
			'description' => null,
			'keywords' => null,
			'cluster' => $clusterId,
			'fournisseur_content' => null,
			'products_url' => "/fp"."/". $clusterId
		);
		$this->db->where('fournisseur_id', $fournisseurId);
		$this->db->update('fournisseur', $data);
	}

	public function get_products_by_fournisseur($id, $offset = 0){
		$this->db->select('*');
		$this->db->from('products');
		$this->db->where('fournisseur_id', $id);
		$this->db->limit(24, $offset);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_marque_fournisseur_by_id($id){
		$this->db->select('name');
		$this->db->from('marque_fournisseur');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_marque_fournisseur_by_product_id($product_id){
		$this->db->select('marque_fournisseur.name');
		$this->db->from('products');
		$this->db->join('marque_fournisseur', 'products.marque_fournisseur_id = marque_fournisseur.id', 'left');
		$this->db->where('products.id', $product_id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_fournisseur_by_cluster($cluster){
		$this->db->select('*');
		$this->db->from('fournisseur');
		$this->db->where('cluster', $cluster);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_fournisseur_by_product_id($product_id) {
		// Sélection des champs nécessaires
		$this->db->select('*');
		$this->db->from('fournisseur');
		$this->db->join('products', 'products.fournisseur_id = fournisseur.fournisseur_id', 'left');
		$this->db->where('products.id', $product_id);
		$query = $this->db->get();
		$results = $query->result();

		// Traitement des données
		$processed_results = array();
		foreach ($results as $result) {
			$processed_name = strtolower($result->name); // Convertir en minuscules
			$processed_name = str_replace(' ', '-', $processed_name); // Remplacer les espaces par des tirets
			$processed_results[] = array(
				'name' => $processed_name,
				'fournisseur_id' => $result->fournisseur_id,
				'url' => $result->url,
				'products_url'=> $result->products_url
			);
		}
		return $processed_results;
	}

	public function get_certification_by_product_id($product_id){
		$this->db->select('certification.name');
		$this->db->from('certif_products');
		$this->db->join('certification', 'certif_products.certif_id = certification.id', 'left');
		$this->db->where('certif_products.product_id', $product_id);
		$query = $this->db->get();
		return $query->result();
	}
	public function get_video_by_rfrence_web($rfrence_web){
		$this->db->select('video_file_name, url_video' );
		$this->db->from('media');
		$this->db->where('x_studio_rfrence_web', $rfrence_web);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_topWeekProducts(){
		// Étape 1: Obtenir les 20 product_id avec le plus grand click_count
		$this->db->select('product_id');
		$this->db->from('product_count');
		$this->db->order_by('click_count', 'DESC');
		$this->db->limit(20);
		$query = $this->db->get();
		$product_ids = array_column($query->result_array(), 'product_id');
		if(empty($product_ids)) {
			return [];  // retourne un tableau vide s'il n'y a pas de résultats
		}
		// Étape 2: Utilisez ces product_id pour obtenir les informations de la table products
		$this->db->select('*');  // Sélectionnez toutes les colonnes, vous pouvez les adapter selon vos besoins
		$this->db->from('products');
		$this->db->where_in('id', $product_ids);  // Suppose que la clé primaire de la table products est 'id'
		$query = $this->db->get();
		return $query->result();
	}

	public function get_custom_elastic($custom_field) {
		$custom_field = rtrim($custom_field, '-cf');
		$custom_elastic = '';
		if (strpos($custom_field, 'fab-') === 0) {
			$custom_elastic = 'Fabrication=Fabrication+' . ucfirst(str_replace('fab-', '', $custom_field));
		} elseif (strpos($custom_field, 'eco') === 0) {
			$custom_elastic = 'Fabrication=Éco-Responsable';
		} elseif (strpos($custom_field, 'goodies2') === 0 || strpos($custom_field, 'liv-express') !== false) {
			$landing = $this->get_landing($custom_field);
			$custom_elastic = 'Thématique='.$landing->id;
		} elseif (strpos($custom_field, 'assemble_') === 0) {
			$custom_elastic = 'Fabrication=Assemblé+en+' . ucfirst(str_replace('assemble_', '', $custom_field));
		} elseif (strpos($custom_field, 'marquage_') === 0) {
			$custom_elastic = 'Pays+de+marquage%5B%5D=' . (str_replace('marquage_', '', $custom_field));
	 	} else {
			$landing = $this->get_landing($custom_field);
			if($landing->landing_ype == 'marque') {
				$custom_elastic = 'Marque%5B%5D=' . $custom_field;
			} elseif($landing->landing_type == 'certification') {
				$custom_elastic = 'Certification%5B%5D=' . $custom_field;
			} else {
				$custom_elastic = '';
			}
		}
		return $custom_elastic;
	}
}
