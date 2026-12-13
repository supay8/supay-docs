using NUnit.Framework;
using Supay;
using Supay.Test.Unit.MockServer;
using Supay.Test.Utils;

namespace Supay.Test.Unit.MockServer.Catalogs;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class GetEmisionBootstrapTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "actividades": [
                {
                  "codigoCaeb": "codigoCaeb",
                  "descripcion": "descripcion",
                  "tipoActividad": "tipoActividad"
                },
                {
                  "codigoCaeb": "codigoCaeb",
                  "descripcion": "descripcion",
                  "tipoActividad": "tipoActividad"
                }
              ],
              "documentosSector": [
                {
                  "codigoActividad": "codigoActividad",
                  "codigoDocumentoSector": 1,
                  "tipoDocumentoSector": "tipoDocumentoSector",
                  "nombre": "nombre"
                },
                {
                  "codigoActividad": "codigoActividad",
                  "codigoDocumentoSector": 1,
                  "tipoDocumentoSector": "tipoDocumentoSector",
                  "nombre": "nombre"
                }
              ],
              "leyendas": [
                {
                  "codigoActividad": "codigoActividad",
                  "descripcionLeyenda": "descripcionLeyenda"
                },
                {
                  "codigoActividad": "codigoActividad",
                  "descripcionLeyenda": "descripcionLeyenda"
                }
              ],
              "tiposMoneda": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "metodosPago": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "unidadesMedida": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "tiposDocumentoIdentidad": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "motivosAnulacion": [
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
                    .WithPath("/v1/companies/id/catalogs/emision-bootstrap")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetEmisionBootstrapAsync(
            new GetEmisionBootstrapCatalogsRequest { Id = "id" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "actividades": [
                {
                  "codigoCaeb": "codigoCaeb",
                  "descripcion": "descripcion",
                  "tipoActividad": "tipoActividad"
                }
              ],
              "documentosSector": [
                {
                  "codigoActividad": "codigoActividad",
                  "codigoDocumentoSector": 1,
                  "tipoDocumentoSector": "tipoDocumentoSector",
                  "nombre": "nombre"
                }
              ],
              "leyendas": [
                {
                  "codigoActividad": "codigoActividad",
                  "descripcionLeyenda": "descripcionLeyenda"
                }
              ],
              "tiposMoneda": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "metodosPago": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "unidadesMedida": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "tiposDocumentoIdentidad": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "motivosAnulacion": [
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
                    .WithPath("/v1/companies/id/catalogs/emision-bootstrap")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetEmisionBootstrapAsync(
            new GetEmisionBootstrapCatalogsRequest { Id = "id" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
