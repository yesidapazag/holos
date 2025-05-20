<?php

use Illuminate\Support\Str;

return [
    'default' => env('DB_CONNECTION', 'sqlsrv'),
	
	'connections' =>[
        
		'sigh' => [
            'driver' => 'sqlsrv',
			'url'  => env('DATABASE_URL'),
            'host' => env('DB_HOST','localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE','forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
			'collation' => 'utf8_general_ci',
            'prefix' => '',
            'encrypt' => 'yes',
            'prefix_indexes' => true,
            'trust_server_certificate' => true,
        ],
	],
];

