#!/usr/bin/env php
<?php

/*
 * This wrapper prepares an environment, similar to running
 * the example on a real web server.
 */

$EXAMPLES_DIR = realpath(__DIR__.'/../examples');
if (count($argv) <= 1) {
    echo "Error: Missing name of the example to run.\n";
    exit(-1);
} else {
    $THIS_SCRIPT = array_shift($argv);
    $EXAMPLE_FILE = array_shift($argv);
}

// Catch more errors
error_reporting(\E_ALL);

// Set time zone to UTC for running tests
date_default_timezone_set('UTC');

// Change to the examples directory
chdir($EXAMPLES_DIR);

// Check that the example exists
if (!file_exists($EXAMPLE_FILE)) {
    echo "Error: example does not exist: $EXAMPLE_FILE\n";
    exit(-1);
}

// Setup the $_GET variable based on command-line arguments
parse_str(implode('&', $argv), $_GET);

// Copy the GET parameters into the REQUEST variable
$_REQUEST = $_GET;

// Use a recorded DBpedia response for the SPARQL examples, so their tests
// do not depend on the availability of dbpedia.org.
if (in_array(basename($EXAMPLE_FILE), ['basic_sparql.php', 'sparql_queryform.php'], true)) {
    require __DIR__.'/bootstrap.php';

    $body = '{"head":{"vars":["country","label"]},"results":{"bindings":[{"country":{"type":"uri","value":"http://dbpedia.org/resource/3G_countries"},"label":{"type":"literal","xml:lang":"en","value":"3G countries"}}]}}';
    $client = new \Test\MockClass\Http\MockClient();
    foreach (['GET', 'POST'] as $method) {
        $client->addMock($method, null, $body, [
            'headers' => ['Content-Type' => 'application/sparql-results+json'],
            'callback' => static fn (\EasyRdf\Http\Client $request): bool => 'http://dbpedia.org/sparql' === explode('?', $request->getUri(), 2)[0],
        ]);
    }
    \EasyRdf\Http::setDefaultHttpClient($client);
}

// Run the example
require $EXAMPLE_FILE;
