using global::System.Globalization;
using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class RegisterEventTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string requestJson = """
            {
              "codigoMotivoEvento": 1,
              "descripcion": "descripcion",
              "cufdEvento": "cufdEvento",
              "fechaHoraInicioEvento": "2024-01-15T09:30:00.000Z",
              "fechaHoraFinEvento": "2024-01-15T09:30:00.000Z"
            }
            """;

        const string mockResponse = """
            {
              "company": {
                "id": "id",
                "nit": "nit",
                "businessName": "businessName"
              },
              "pos": {
                "id": "id",
                "codigoSucursal": 1,
                "codigoPuntoVenta": 1,
                "description": "description"
              },
              "response": {
                "transaccion": true,
                "codigoRecepcion": "codigoRecepcion",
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
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/events/posId")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RegisterEventAsync(
            new SignificantEventRequest
            {
                PosId = "posId",
                CodigoMotivoEvento = 1,
                Descripcion = "descripcion",
                CufdEvento = "cufdEvento",
                FechaHoraInicioEvento = DateTime.Parse(
                    "2024-01-15T09:30:00.000Z",
                    null,
                    DateTimeStyles.AdjustToUniversal
                ),
                FechaHoraFinEvento = DateTime.Parse(
                    "2024-01-15T09:30:00.000Z",
                    null,
                    DateTimeStyles.AdjustToUniversal
                ),
            }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string requestJson = """
            {
              "codigoMotivoEvento": 1,
              "descripcion": "descripcion",
              "cufdEvento": "cufdEvento",
              "fechaHoraInicioEvento": "2024-01-15T09:30:00.000Z",
              "fechaHoraFinEvento": "2024-01-15T09:30:00.000Z"
            }
            """;

        const string mockResponse = """
            {
              "company": {
                "id": "id",
                "nit": "nit",
                "businessName": "businessName"
              },
              "pos": {
                "id": "id",
                "codigoSucursal": 1,
                "codigoPuntoVenta": 1,
                "description": "description"
              },
              "response": {
                "transaccion": true,
                "codigoRecepcion": "codigoRecepcion",
                "mensajes": [
                  {}
                ]
              }
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/events/posId")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RegisterEventAsync(
            new SignificantEventRequest
            {
                PosId = "posId",
                CodigoMotivoEvento = 1,
                Descripcion = "descripcion",
                CufdEvento = "cufdEvento",
                FechaHoraInicioEvento = DateTime.Parse(
                    "2024-01-15T09:30:00.000Z",
                    null,
                    DateTimeStyles.AdjustToUniversal
                ),
                FechaHoraFinEvento = DateTime.Parse(
                    "2024-01-15T09:30:00.000Z",
                    null,
                    DateTimeStyles.AdjustToUniversal
                ),
            }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
