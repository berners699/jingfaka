<?php
return [
    'type' => 'mysql',
    'hostname' => 'db',
    'database' => getenv('MYSQL_DATABASE'),
    'username' => getenv('MYSQL_USER'),
    'password' => getenv('MYSQL_PASSWORD'),
    'hostport' => '3306',
    'charset' => 'utf8',
    'prefix' => '',
    'debug' => false,
    'deploy' => 0,
    'rw_separate' => false,
    'fields_strict' => true,
    'resultset_type' => 'array',
    'auto_timestamp' => false,
    'datetime_format' => 'Y-m-d H:i:s',
];
