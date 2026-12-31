<?php

// Laminas provides the HTTP client used for testing. These aliases let PHPStan
// analyse the library's optional Zend\Http compatibility.
class_alias(\Laminas\Http\Client::class, 'Zend\\Http\\Client');
class_alias(\Laminas\Http\Response::class, 'Zend\\Http\\Response');
class_alias(\Laminas\Http\Request::class, 'Zend\\Http\\Request');
class_alias(\Laminas\Http\Client\Adapter\Curl::class, 'Zend\\Http\\Client\\Adapter\\Curl');
