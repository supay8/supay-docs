# Supay PHP Library

[![fern shield](https://img.shields.io/badge/%F0%9F%8C%BF-Built%20with%20Fern-brightgreen)](https://buildwithfern.com?utm_source=github&utm_medium=github&utm_campaign=readme&utm_source=Supay%2FPHP)
[![php shield](https://img.shields.io/badge/php-packagist-pink)](https://packagist.org/packages/supay/supay)

Emite facturas electrónicas ante el SIAT de Bolivia con una sola llamada.
Supay arma el XML, lo firma, gestiona CUIS/CUFD y contingencias, y te devuelve el resultado.


## Table of Contents

- [Documentation](#documentation)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Environments](#environments)
- [Exception Handling](#exception-handling)
- [Pagination](#pagination)
- [Advanced](#advanced)
  - [Custom Client](#custom-client)
  - [Retries](#retries)
  - [Timeouts](#timeouts)
- [Contributing](#contributing)

## Documentation

API reference documentation is available [here](https://docs.supay.dev).

## Requirements

This SDK requires PHP ^8.1.

## Installation

```sh
composer require supay/supay
```

## Usage

Instantiate and use the client with the following:

```php
<?php

namespace Example;

use Supay\Supay;
use Supay\Types\EmitInvoiceRequest;
use Supay\Types\CustomerInput;
use Supay\Types\DocumentType;
use Supay\Types\InvoiceItemInput;

$client = new Supay(
    apiKey: '<value>',
);
$client->invoices->emit(
    new EmitInvoiceRequest([
        'posId' => '5226da47-74da-4b27-a26d-892c62fa6d26',
        'customer' => new CustomerInput([
            'documentType' => DocumentType::Ci->value,
            'documentNumber' => '1234567',
            'name' => 'Cliente de prueba',
        ]),
        'items' => [
            new InvoiceItemInput([
                'sku' => 'PRODUCTO-001',
                'description' => 'Producto de prueba',
                'codigoActividad' => '101010',
                'codigoProductoSin' => 5113100,
                'unidadMedida' => 58,
                'quantity' => 1,
                'price' => 150,
            ]),
        ],
        'sector' => '1',
    ]),
);

```

## Environments

This SDK allows you to configure different environments for API requests.

```php
The SDK defaults to the `Production` environment. To use a different environment, pass it to the client constructor:

```php
use Supay\Supay;
use Supay\Environments;

$client = new Supay(
    token: '<YOUR_TOKEN>',
    options: [
        'baseUrl' => Environments::Local->value
    ]
);
```

Available environments:
- `Environments::Production`
- `Environments::Local`
```

## Exception Handling

When the API returns a non-success status code (4xx or 5xx response), an exception will be thrown.

```php
use Supay\Exceptions\SupayApiException;
use Supay\Exceptions\SupayException;

try {
    $response = $client->invoices->emit(/* ... */);
} catch (SupayApiException $e) {
    echo 'API Exception occurred: ' . $e->getMessage() . "\n";
    echo 'Status Code: ' . $e->getCode() . "\n";
    echo 'Response Body: ' . $e->getBody() . "\n";
    // Optionally, rethrow the exception or handle accordingly.
}
```

## Pagination

List endpoints return a `Pager<T>` which lets you loop over all items and the SDK will automatically make multiple HTTP requests for you.

```php
use Supay\Supay;

$client = new Supay(
    '<YOUR_TOKEN>',
    ['baseUrl' => 'https://api.example.com'],
);

$items = $client->catalogs->searchProducts(['limit' => 10]);

foreach ($items as $item) {
    var_dump($item);
}
```
You can also iterate page-by-page:

```php
foreach ($items->getPages() as $page) {
    foreach ($page->getItems() as $pageItem) {
        var_dump($pageItem);
    }
}
```


## Advanced

### Custom Client

This SDK is built to work with any HTTP client that implements the [PSR-18](https://www.php-fig.org/psr/psr-18/) `ClientInterface`.
By default, if no client is provided, the SDK will use `php-http/discovery` to find an installed HTTP client.
However, you can pass your own client that adheres to `ClientInterface`:

```php
use Supay\Supay;

// Pass any PSR-18 compatible HTTP client implementation.
// For example, using Guzzle:
$customClient = new \GuzzleHttp\Client([
    'timeout' => 5.0,
]);

$client = new Supay(options: [
    'client' => $customClient
]);

// Or using Symfony HttpClient:
// $customClient = (new \Symfony\Component\HttpClient\Psr18Client())
//     ->withOptions(['timeout' => 5.0]);
//
// $client = new Supay(options: [
//     'client' => $customClient
// ]);
```

### Retries

The SDK is instrumented with automatic retries with exponential backoff. A request will be retried as long
as the request is deemed retryable and the number of retry attempts has not grown larger than the configured
retry limit (default: 2).

A request is deemed retryable when any of the following HTTP status codes is returned:

- [408](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/408) (Timeout)
- [429](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/429) (Too Many Requests)
- [5XX](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#server_error_responses) (All server errors, including 500)


Use the `maxRetries` request option to configure this behavior.

```php
$response = $client->invoices->emit(
    ...,
    options: [
        'maxRetries' => 0 // Override maxRetries at the request level
    ]
);
```

### Timeouts

The SDK does not set a default timeout, so the underlying HTTP client's own default applies. Use the
`timeout` option to configure this behavior.

```php
$response = $client->invoices->emit(
    ...,
    options: [
        'timeout' => 3.0 // Override timeout at the request level
    ]
);
```

## Contributing

While we value open-source contributions to this SDK, this library is generated programmatically.
Additions made directly to this library would have to be moved over to our generation code,
otherwise they would be overwritten upon the next generated release. Feel free to open a PR as
a proof of concept, but know that we will not be able to merge it as-is. We suggest opening
an issue first to discuss with us!

On the other hand, contributions to the README are always very welcome!
