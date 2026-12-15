using NUnit.Framework;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Invoices;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class ListSectorsTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            [
              {
                "codigo": 1,
                "nombre": "nombre",
                "estado": "estado",
                "tipoDocumento": 1,
                "operacion": "operacion",
                "fachada": "fachada",
                "layout": "layout",
                "modalidades": [
                  1,
                  1
                ],
                "soportado": true,
                "tieneBuilder": true,
                "emisionIndividual": true,
                "emisionMasiva": true,
                "requiereArchivo": true,
                "conDetalle": true,
                "detalleUnico": true,
                "montoSujetoIvaCero": true,
                "esAjuste": true,
                "habilitado": true,
                "camposDatosSector": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  },
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  }
                ],
                "camposDatosSectorDetalle": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  },
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  }
                ]
              },
              {
                "codigo": 1,
                "nombre": "nombre",
                "estado": "estado",
                "tipoDocumento": 1,
                "operacion": "operacion",
                "fachada": "fachada",
                "layout": "layout",
                "modalidades": [
                  1,
                  1
                ],
                "soportado": true,
                "tieneBuilder": true,
                "emisionIndividual": true,
                "emisionMasiva": true,
                "requiereArchivo": true,
                "conDetalle": true,
                "detalleUnico": true,
                "montoSujetoIvaCero": true,
                "esAjuste": true,
                "habilitado": true,
                "camposDatosSector": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  },
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  }
                ],
                "camposDatosSectorDetalle": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  },
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo",
                    "etiqueta": "etiqueta",
                    "ejemplo": "ejemplo"
                  }
                ]
              }
            ]
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/invoices/sectors")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Invoices.ListSectorsAsync();
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            [
              {
                "codigo": 1,
                "nombre": "nombre",
                "estado": "estado",
                "tipoDocumento": 1,
                "operacion": "operacion",
                "fachada": "fachada",
                "layout": "layout",
                "modalidades": [
                  1
                ],
                "soportado": true,
                "tieneBuilder": true,
                "emisionIndividual": true,
                "emisionMasiva": true,
                "requiereArchivo": true,
                "conDetalle": true,
                "detalleUnico": true,
                "montoSujetoIvaCero": true,
                "esAjuste": true,
                "habilitado": true,
                "camposDatosSector": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo"
                  }
                ],
                "camposDatosSectorDetalle": [
                  {
                    "json": "json",
                    "requerido": true,
                    "tipo": "tipo"
                  }
                ]
              }
            ]
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/invoices/sectors")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Invoices.ListSectorsAsync();
        JsonAssert.AreEqual(response, mockResponse);
    }
}
