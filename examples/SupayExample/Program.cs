using Supay;

var supay = new SupayClient(
    apiKey: "sup_test_59d9bb98_0a0ab27f13a238de194f434e59800d1b",
    clientOptions: new ClientOptions
    {
        BaseUrl = "http://localhost:8081"
    }
);

var health = await supay.System.HealthCheckAsync();
Console.WriteLine(health);