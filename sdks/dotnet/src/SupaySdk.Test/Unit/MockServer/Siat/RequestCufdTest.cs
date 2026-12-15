using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class RequestCufdTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "success": true,
              "cufd": "cufd",
              "fechaVigencia": "2024-01-15T09:30:00.000Z",
              "codigoControl": "codigoControl",
              "direccion": "direccion",
              "codigoQr": "codigoQr",
              "mensajes": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/cufd/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RequestCufdAsync(
            new RequestCufdSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "success": true,
              "cufd": "cufd",
              "fechaVigencia": "2024-01-15T09:30:00.000Z",
              "codigoControl": "codigoControl",
              "direccion": "direccion",
              "codigoQr": "codigoQr",
              "mensajes": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/cufd/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RequestCufdAsync(
            new RequestCufdSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
