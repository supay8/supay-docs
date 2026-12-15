# Supay C# Library

[![fern shield](https://img.shields.io/badge/%F0%9F%8C%BF-Built%20with%20Fern-brightgreen)](https://buildwithfern.com?utm_source=github&utm_medium=github&utm_campaign=readme&utm_source=Supay%2FC%23)
[![nuget shield](https://img.shields.io/nuget/v/Supay)](https://nuget.org/packages/Supay)

Emite facturas electrónicas ante el SIAT de Bolivia con una sola llamada.
Supay arma el XML, lo firma, gestiona CUIS/CUFD y contingencias, y te devuelve el resultado.


## Table of Contents

- [Documentation](#documentation)
- [Requirements](#requirements)
- [Installation](#installation)
- [Reference](#reference)
- [Usage](#usage)
- [Environments](#environments)
- [Exception Handling](#exception-handling)
- [Pagination](#pagination)
- [Advanced](#advanced)
  - [Retries](#retries)
  - [Timeouts](#timeouts)
  - [Raw Response](#raw-response)
  - [Additional Headers](#additional-headers)
  - [Additional Query Parameters](#additional-query-parameters)
  - [Additional Body Properties](#additional-body-properties)
  - [Forward Compatible Enums](#forward-compatible-enums)
- [Contributing](#contributing)

## Documentation

API reference documentation is available [here](https://docs.supay.dev).

## Requirements

This SDK requires:
- .NET 8 and above
- .NET Framework 4.6.2 and above
- .NET Standard 2.0 and above

## Installation

```sh
dotnet add package Supay
```

## Reference

A full reference for this library is available [here](./reference.md).

## Usage

Instantiate and use the client with the following:

```csharp
using SupaySdk;

var client = new Supay("API_KEY");
await client.Invoices.EmitAsync(
    new EmitInvoiceRequest
    {
        PosId = "5226da47-74da-4b27-a26d-892c62fa6d26",
        Sector = "1",
        Customer = new CustomerInput
        {
            DocumentType = DocumentType.Ci,
            DocumentNumber = "1234567",
            Name = "Cliente de prueba",
        },
        Items = new List<InvoiceItemInput>()
        {
            new InvoiceItemInput
            {
                Sku = "PRODUCTO-001",
                Description = "Producto de prueba",
                CodigoActividad = "101010",
                CodigoProductoSin = 5113100,
                UnidadMedida = 58,
                Quantity = 1,
                Price = 150,
            },
        },
    }
);
```

## Environments

This SDK allows you to configure different environments for API requests.

```csharp
using SupaySdk;

var client = new Supay(clientOptions: new ClientOptions
{
    BaseUrl = SupayEnvironment.Production
});
```

## Exception Handling

When the API returns a non-success status code (4xx or 5xx response), a subclass of the following error
will be thrown.

```csharp
using SupaySdk;

try {
    var response = await client.Invoices.EmitAsync(...);
} catch (SupayApiException e) {
    System.Console.WriteLine(e.Body);
    System.Console.WriteLine(e.StatusCode);

    // Access the raw HTTP response (status code, URL, headers) off the exception
    var rawResponse = e.RawResponse;
    if (rawResponse != null)
    {
        System.Console.WriteLine(rawResponse.Url);
        if (rawResponse.Headers.TryGetValue("X-Request-Id", out var requestId))
        {
            System.Console.WriteLine($"Request ID: {requestId}");
        }
    }
}
```

## Pagination

List endpoints are paginated. The SDK provides an async enumerable so that you can simply loop over the items:

```csharp
using SupaySdk;

var client = new Supay("API_KEY");
var items = await client.Catalogs.SearchProductsAsync(
    new SearchProductsCatalogsRequest { CompanyId = "companyId" }
);

await foreach (var item in items)
{
    // do something with item
}
```

## Advanced

### Retries

The SDK is instrumented with automatic retries with exponential backoff. A request will be retried as long
as the request is deemed retryable and the number of retry attempts has not grown larger than the configured
retry limit (default: 2).

A request is deemed retryable when any of the following HTTP status codes is returned:
- [408](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/408) (Timeout)
- [429](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/429) (Too Many Requests)
- [5XX](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#server_error_responses) (All server errors, including 500)

Use the `MaxRetries` request option to configure this behavior.

```csharp
var response = await client.Invoices.EmitAsync(
    ...,
    new RequestOptions {
        MaxRetries = 0 // Override MaxRetries at the request level
    }
);
```

### Timeouts

The SDK defaults to a 30 second timeout. Use the `Timeout` option to configure this behavior.

```csharp
var response = await client.Invoices.EmitAsync(
    ...,
    new RequestOptions {
        Timeout = TimeSpan.FromSeconds(3) // Override timeout to 3s
    }
);
```

### Raw Response

Access raw HTTP response data (status code, headers, URL) alongside parsed response data using the `.WithRawResponse()` method.

```csharp
using SupaySdk;

// Access raw response data (status code, headers, etc.) alongside the parsed response
var result = await client.Invoices.EmitAsync(...).WithRawResponse();

// Access the parsed data
var data = result.Data;

// Access raw response metadata
var statusCode = result.RawResponse.StatusCode;
var headers = result.RawResponse.Headers;
var url = result.RawResponse.Url;

// Access specific headers (case-insensitive)
if (headers.TryGetValue("X-Request-Id", out var requestId))
{
    System.Console.WriteLine($"Request ID: {requestId}");
}

// For the default behavior, simply await without .WithRawResponse()
var parsedData = await client.Invoices.EmitAsync(...);

// .WithRawResponse() also works on streaming endpoints (returns IAsyncEnumerable<T> + RawResponse)
// and on endpoints with no response body (returns RawResponse only).
```

### Additional Headers

If you would like to send additional headers as part of the request, use the `AdditionalHeaders` request option.

```csharp
var response = await client.Invoices.EmitAsync(
    ...,
    new RequestOptions {
        AdditionalHeaders = new Dictionary<string, string?>
        {
            { "X-Custom-Header", "custom-value" }
        }
    }
);
```

### Additional Query Parameters

If you would like to send additional query parameters as part of the request, use the `AdditionalQueryParameters` request option.

```csharp
var response = await client.Invoices.EmitAsync(
    ...,
    new RequestOptions {
        AdditionalQueryParameters = new Dictionary<string, string>
        {
            { "custom_param", "custom-value" }
        }
    }
);
```

### Additional Body Properties

If you would like to send additional body properties as part of the request, use the `AdditionalBodyProperties` request option.
These properties are merged into the serialized JSON body using their wire-format names; on a key collision the additional
property wins, and nested objects are merged recursively. If the endpoint has no request body, the additional properties
are sent as the JSON body. Form-urlencoded requests merge the additional properties the same way before encoding;
multipart (file upload) requests are not supported.

```csharp
var response = await client.Invoices.EmitAsync(
    ...,
    new RequestOptions {
        AdditionalBodyProperties = new Dictionary<string, object>
        {
            { "custom_field", "custom-value" }
        }
    }
);
```

### Forward Compatible Enums

This SDK uses forward-compatible enums that can handle unknown values gracefully.

```csharp
using SupaySdk;

// Using a built-in value
var syncOperationResultStatus = SyncOperationResultStatus.Success;

// Using a custom value
var customSyncOperationResultStatus = SyncOperationResultStatus.FromCustom("custom-value");

// Using in a switch statement
switch (syncOperationResultStatus.Value)
{
    case SyncOperationResultStatus.Values.Success:
        Console.WriteLine("Success");
        break;
    default:
        Console.WriteLine($"Unknown value: {syncOperationResultStatus.Value}");
        break;
}

// Explicit casting
string syncOperationResultStatusString = (string)SyncOperationResultStatus.Success;
SyncOperationResultStatus syncOperationResultStatusFromString = (SyncOperationResultStatus)"SUCCESS";
```

## Contributing

While we value open-source contributions to this SDK, this library is generated programmatically.
Additions made directly to this library would have to be moved over to our generation code,
otherwise they would be overwritten upon the next generated release. Feel free to open a PR as
a proof of concept, but know that we will not be able to merge it as-is. We suggest opening
an issue first to discuss with us!

On the other hand, contributions to the README are always very welcome!
