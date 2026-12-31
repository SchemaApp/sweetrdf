<?php

// Minimal definitions for optional HTTP integrations when their packages are not installed.

namespace Laminas\Http {
    if (!class_exists('Laminas\Http\Response', false)) {
        class Response
        {
            public function isRedirect(...$args)
            {
            }

            public function isSuccessful(...$args)
            {
            }

            public function getHeader(...$args)
            {
            }

            public function getStatus(...$args)
            {
            }

            public function getBody(...$args)
            {
            }

            public function getMessage(...$args)
            {
            }
        }
    }
}

namespace Laminas\Http {
    if (!class_exists('Laminas\Http\Client', false)) {
        class Client
        {
            public function __construct(...$args)
            {
            }

            public function resetParameters(...$args)
            {
            }

            public function setConfig(...$args)
            {
            }

            public function setMethod(...$args)
            {
            }

            public function setHeaders(...$args)
            {
            }

            public function setUri(...$args)
            {
            }

            public function setRawData(...$args)
            {
            }

            /** @return \Laminas\Http\Response */
            public function request(...$args)
            {
            }

            /** @return \Laminas\Http\Response */
            public function send(...$args)
            {
            }
        }
    }
}

namespace {
    if (!class_exists('Zend\Http\Client', false)) {
        class_alias('Laminas\Http\Client', 'Zend\Http\Client');
    }
    if (!class_exists('Zend\Http\Response', false)) {
        class_alias('Laminas\Http\Response', 'Zend\Http\Response');
    }
}

namespace Zend\Http\Client\Adapter {
    if (!class_exists('Zend\Http\Client\Adapter\Curl', false)) {
        class Curl
        {
        }
    }
}
