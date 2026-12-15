# Supay Java Library

[![fern shield](https://img.shields.io/badge/%F0%9F%8C%BF-Built%20with%20Fern-brightgreen)](https://buildwithfern.com?utm_source=github&utm_medium=github&utm_campaign=readme&utm_source=Supay%2FJava)

Emite facturas electrónicas ante el SIAT de Bolivia con una sola llamada.
Supay arma el XML, lo firma, gestiona CUIS/CUFD y contingencias, y te devuelve el resultado.


## Table of Contents

- [Documentation](#documentation)
- [Reference](#reference)
- [Usage](#usage)
- [Environments](#environments)
- [Base Url](#base-url)
- [Exception Handling](#exception-handling)
- [Advanced](#advanced)
  - [Custom Client](#custom-client)
  - [Retries](#retries)
  - [Timeouts](#timeouts)
  - [Custom Headers](#custom-headers)
  - [Additional Body Properties](#additional-body-properties)
  - [Access Raw Response Data](#access-raw-response-data)
- [Contributing](#contributing)

## Documentation

API reference documentation is available [here](https://docs.supay.dev).

## Reference

A full reference for this library is available [here](./reference.md).

## Usage

Instantiate and use the client with the following:

```java
package com.example.usage;

import dev.supay.Supay;
import dev.supay.types.CustomerInput;
import dev.supay.types.DocumentType;
import dev.supay.types.EmitInvoiceRequest;
import dev.supay.types.InvoiceItemInput;
import java.util.Arrays;
import java.util.Optional;

public class Example {
    public static void main(String[] args) {
        Supay client = Supay
            .builder()
            .apiKey("<value>")
            .build();

        client.invoices().emit(
            EmitInvoiceRequest
                .builder()
                .posId("5226da47-74da-4b27-a26d-892c62fa6d26")
                .customer(
                    CustomerInput
                        .builder()
                        .documentNumber("1234567")
                        .name("Cliente de prueba")
                        .documentType(DocumentType.CI)
                        .build()
                )
                .items(
                    Optional.of(
                        Arrays.asList(
                            InvoiceItemInput
                                .builder()
                                .sku("PRODUCTO-001")
                                .description("Producto de prueba")
                                .codigoProductoSin(5113100L)
                                .unidadMedida(58)
                                .quantity(1.0)
                                .price(150.0)
                                .codigoActividad("101010")
                                .build()
                        )
                    )
                )
                .sector("1")
                .build()
        );
    }
}
```

## Environments

This SDK allows you to configure different environments for API requests.

```java
import dev.supay.Supay;
import dev.supay.core.Environment;

Supay client = Supay
    .builder()
    .environment(Environment.PRODUCTION)
    .build();
```

## Base Url

You can set a custom base URL when constructing the client.

```java
import dev.supay.Supay;

Supay client = Supay
    .builder()
    .url("https://example.com")
    .build();
```

## Exception Handling

When the API returns a non-success status code (4xx or 5xx response), an API exception will be thrown.

```java
import dev.supay.core.SupayApiException;

try{
    client.invoices().emit(...);
} catch (SupayApiException e){
    // Do something with the API exception...
}
```

## Advanced

### Custom Client

This SDK is built to work with any instance of `OkHttpClient`. By default, if no client is provided, the SDK will construct one.
However, you can pass your own client like so:

```java
import dev.supay.Supay;
import okhttp3.OkHttpClient;

OkHttpClient customClient = ...;

Supay client = Supay
    .builder()
    .httpClient(customClient)
    .build();
```

### Retries

The SDK is instrumented with automatic retries with exponential backoff. A request will be retried as long
as the request is deemed retryable and the number of retry attempts has not grown larger than the configured
retry limit (default: 2). Before defaulting to exponential backoff, the SDK will first attempt to respect
the `Retry-After` header (as either in seconds or as an HTTP date), and then the `X-RateLimit-Reset` header
(as a Unix timestamp in epoch seconds); failing both of those, it will fall back to exponential backoff.

A request is deemed retryable when any of the following HTTP status codes is returned:

- [408](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/408) (Timeout)
- [429](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/429) (Too Many Requests)
- [5XX](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#server_error_responses) (All server errors, including 500)


Use the `maxRetries` client option to configure this behavior.

```java
import dev.supay.Supay;

Supay client = Supay
    .builder()
    .maxRetries(1)
    .build();
```

### Timeouts

The SDK defaults to a 60 second timeout. You can configure this with a timeout option at the client or request level.
```java
import dev.supay.Supay;
import dev.supay.core.RequestOptions;

// Client level
Supay client = Supay
    .builder()
    .timeout(60)
    .build();

// Request level
client.invoices().emit(
    ...,
    RequestOptions
        .builder()
        .timeout(60)
        .build()
);
```

### Custom Headers

The SDK allows you to add custom headers to requests. You can configure headers at the client level or at the request level.

```java
import dev.supay.Supay;
import dev.supay.core.RequestOptions;

// Client level
Supay client = Supay
    .builder()
    .addHeader("X-Custom-Header", "custom-value")
    .addHeader("X-Request-Id", "abc-123")
    .build();
;

// Request level
client.invoices().emit(
    ...,
    RequestOptions
        .builder()
        .addHeader("X-Request-Header", "request-value")
        .build()
);
```

### Additional Body Properties

If you need to send a request body property that is not yet part of the SDK (for example, a beta field),
use the `addBodyProperty` request option. Properties are sent with the key exactly as given and override
any property with the same key; for endpoints without a request body, they are sent as a JSON body.
This is supported for JSON and form-urlencoded request bodies, but not for multipart (file upload) requests.

```java
import dev.supay.core.RequestOptions;

client.invoices().emit(
    ...,
    RequestOptions
        .builder()
        .addBodyProperty("extra_field", "extra-value")
        .build()
);
```

### Access Raw Response Data

The SDK provides access to raw response data, including headers, through the `withRawResponse()` method.
The `withRawResponse()` method returns a raw client that wraps all responses with `body()` and `headers()` methods.
(A normal client's `response` is identical to a raw client's `response.body()`.)

```java
SupayHttpResponse response = client.invoices().withRawResponse().emit(...);

System.out.println(response.body());
System.out.println(response.headers().get("X-My-Header"));
```

## Contributing

While we value open-source contributions to this SDK, this library is generated programmatically.
Additions made directly to this library would have to be moved over to our generation code,
otherwise they would be overwritten upon the next generated release. Feel free to open a PR as
a proof of concept, but know that we will not be able to merge it as-is. We suggest opening
an issue first to discuss with us!

On the other hand, contributions to the README are always very welcome!
