# Reference
## system
<details><summary><code>client.System.<a href="/src/SupaySdk/System/SystemClient.cs">HealthAsync</a>() -> WithRawResponseTask&lt;HealthStatus&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.System.HealthAsync();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.Branches.<a href="/src/SupaySdk/Branches/BranchesClient.cs">ListAsync</a>(ListBranchesRequest { ... }) -> WithRawResponseTask&lt;BranchList&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Branches.ListAsync(new ListBranchesRequest());
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `ListBranchesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.<a href="/src/SupaySdk/Branches/BranchesClient.cs">CreateAsync</a>(CreateBranchRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Branches.CreateAsync(
    new CreateBranchRequest { CompanyId = "companyId", Name = "name" }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `CreateBranchRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.<a href="/src/SupaySdk/Branches/BranchesClient.cs">GetAsync</a>(GetBranchesRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Branches.GetAsync(new GetBranchesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetBranchesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.<a href="/src/SupaySdk/Branches/BranchesClient.cs">UpdateAsync</a>(UpdateBranchRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Branches.UpdateAsync(new UpdateBranchRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `UpdateBranchRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.<a href="/src/SupaySdk/Branches/BranchesClient.cs">DeleteAsync</a>(DeleteBranchesRequest { ... }) -> WithRawResponseTask</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Branches.DeleteAsync(new DeleteBranchesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `DeleteBranchesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>client.Pos.<a href="/src/SupaySdk/Pos/PosClient.cs">ListAsync</a>(ListPosRequest { ... }) -> WithRawResponseTask&lt;PointOfSaleList&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Pos.ListAsync(new ListPosRequest());
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `ListPosRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.<a href="/src/SupaySdk/Pos/PosClient.cs">CreateAsync</a>(CreatePosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Pos.CreateAsync(
    new CreatePosRequest
    {
        BranchId = "branchId",
        Name = "name",
        Description = "description",
    }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `CreatePosRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.<a href="/src/SupaySdk/Pos/PosClient.cs">GetAsync</a>(GetPosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Pos.GetAsync(new GetPosRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetPosRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.<a href="/src/SupaySdk/Pos/PosClient.cs">DeleteAsync</a>(DeletePosRequest { ... }) -> WithRawResponseTask</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Pos.DeleteAsync(new DeletePosRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `DeletePosRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.<a href="/src/SupaySdk/Pos/PosClient.cs">UpdateAsync</a>(UpdatePosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Pos.UpdateAsync(new UpdatePosRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `UpdatePosRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">SetupAsync</a>(SetupRequest { ... }) -> WithRawResponseTask&lt;SetupResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Deja el punto de venta listo para emitir en una sola llamada: solicita CUIS,
sincroniza catálogos y solicita CUFD. Puedes repetirlo sin riesgo: reutiliza lo vigente.

Un HTTP 200 no garantiza que todo salió bien: revisa `readiness.ready` y `errors`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.SetupAsync(new SetupRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `SetupRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">RequestCuisAsync</a>(RequestCuisSiatRequest { ... }) -> WithRawResponseTask&lt;CuisResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Fuerza la renovación del CUIS del punto de venta. Normalmente basta con `siat.setup`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.RequestCuisAsync(new RequestCuisSiatRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `RequestCuisSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">RequestCufdAsync</a>(RequestCufdSiatRequest { ... }) -> WithRawResponseTask&lt;CufdResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Fuerza la renovación del CUFD (código diario). Requiere un CUIS vigente. Normalmente Supay lo renueva solo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.RequestCufdAsync(new RequestCufdSiatRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `RequestCufdSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">SyncCatalogsAsync</a>(SyncCatalogsSiatRequest { ... }) -> WithRawResponseTask&lt;SyncSummary&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Descarga del SIAT los catálogos de códigos del punto de venta. Revisa `operations` y `errors` en la respuesta.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.SyncCatalogsAsync(new SyncCatalogsSiatRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `SyncCatalogsSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">RegisterEventAsync</a>(SignificantEventRequest { ... }) -> WithRawResponseTask&lt;SignificantEventResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Informa al SIAT un periodo sin conexión (evento significativo). Necesario antes de enviar facturas `OFFLINE` en un paquete.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.RegisterEventAsync(
    new SignificantEventRequest
    {
        PosId = "posId",
        CodigoMotivoEvento = 1,
        Descripcion = "descripcion",
        CufdEvento = "cufdEvento",
        FechaHoraInicioEvento = new DateTime(2024, 01, 15, 09, 30, 00, 000),
        FechaHoraFinEvento = new DateTime(2024, 01, 15, 09, 30, 00, 000),
    }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `SignificantEventRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">SendPackageAsync</a>(PackageRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Envía al SIAT las facturas que quedaron `OFFLINE`. No crea facturas nuevas.
Guarda el `batchId` de la respuesta y valídalo con `siat.validatePackage`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.SendPackageAsync(new PackageRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `PackageRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">ValidatePackageAsync</a>(ValidatePackageSiatRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Consulta al SIAT el resultado de un paquete. Después consulta cada factura por su `id`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.ValidatePackageAsync(new ValidatePackageSiatRequest { BatchId = "batchId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `ValidatePackageSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">SendBulkAsync</a>(BulkRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Envía un lote de facturas `PENDING`. Es la única vía para el sector 30.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.SendBulkAsync(new BulkRequest { PosId = "posId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `BulkRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">ValidateBulkAsync</a>(ValidateBulkSiatRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Consulta al SIAT el resultado de un lote masivo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.ValidateBulkAsync(new ValidateBulkSiatRequest { BatchId = "batchId" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `ValidateBulkSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">ListCatalogsAsync</a>() -> WithRawResponseTask&lt;Dictionary&lt;string, SiatCatalogResult&gt;&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Todos los catálogos sincronizados, agrupados por tipo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.ListCatalogsAsync();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.<a href="/src/SupaySdk/Siat/SiatClient.cs">GetCatalogAsync</a>(GetCatalogSiatRequest { ... }) -> WithRawResponseTask&lt;SiatCatalogResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Un catálogo sincronizado, por su tipo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.GetCatalogAsync(new GetCatalogSiatRequest { Tipo = "tipo" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetCatalogSiatRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>client.Catalogs.<a href="/src/SupaySdk/Catalogs/CatalogsClient.cs">GetReadinessAsync</a>(GetReadinessCatalogsRequest { ... }) -> WithRawResponseTask&lt;CatalogReadiness&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.GetReadinessAsync(
    new GetReadinessCatalogsRequest { CompanyId = "companyId" }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetReadinessCatalogsRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Catalogs.<a href="/src/SupaySdk/Catalogs/CatalogsClient.cs">SearchProductsAsync</a>(SearchProductsCatalogsRequest { ... }) -> Pager&lt;SinProduct&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Busca el `codigoProductoSin` que corresponde a lo que vendes.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.SearchProductsAsync(
    new SearchProductsCatalogsRequest { CompanyId = "companyId" }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `SearchProductsCatalogsRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Catalogs.<a href="/src/SupaySdk/Catalogs/CatalogsClient.cs">GetEmissionBootstrapAsync</a>(GetEmissionBootstrapCatalogsRequest { ... }) -> WithRawResponseTask&lt;EmisionBootstrapResult&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
unidades de medida, tipos de documento y motivos de anulación.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.GetEmissionBootstrapAsync(
    new GetEmissionBootstrapCatalogsRequest { CompanyId = "companyId" }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetEmissionBootstrapCatalogsRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">ListAsync</a>(ListInvoicesRequest { ... }) -> Pager&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
de conexión) antes de volver a emitir.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.ListAsync(new ListInvoicesRequest());
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `ListInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">CreateAsync</a>(EmitInvoiceRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Guarda la factura en estado `PENDING` sin enviarla al SIAT. Emítela después
con `invoices.emitDraft`. Para el caso normal usa `invoices.emit`, que hace
ambas cosas en una llamada.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.CreateAsync(
    new EmitInvoiceRequest
    {
        PosId = "posId",
        Customer = new CustomerInput { DocumentNumber = "documentNumber", Name = "name" },
    }
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">EmitAsync</a>(EmitInvoiceRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Valida, crea y envía la factura al SIAT en una sola llamada.

Lee `status` en la respuesta:
- `ACCEPTED`: aceptada. Guarda `id` y `cuf`.
- `OBSERVED`: recibida con observaciones (ver `siatMensajes`).
- `OFFLINE`: el SIAT no respondió; la factura quedó firmada en contingencia
  y se enviará en un paquete (`contingencyEventId`).

**Cada llamada crea una factura nueva** y nunca se reintenta automáticamente.
Si no recibes respuesta, busca la factura con `invoices.list` antes de repetir.
Si un error trae `error.invoiceId`, la factura ya existe.

El sector 30 no se emite aquí: usa `siat.sendBulk`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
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
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">ListSectorsAsync</a>() -> WithRawResponseTask&lt;IEnumerable&lt;SectorProfile&gt;&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Perfiles de todos los sectores: qué campos acepta `data` (`camposDatosSector`) y
`items[].data` (`camposDatosSectorDetalle`), cuáles son obligatorios y si están
habilitados para tu empresa (`habilitado`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.ListSectorsAsync();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">EmitDraftAsync</a>(EmitDraftInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Emite una factura `PENDING` creada con `invoices.create`. No crea una factura nueva.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.EmitDraftAsync(new EmitDraftInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `EmitDraftInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">GetAsync</a>(GetInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Devuelve la factura guardada en Supay. Úsalo para conocer su `status` sin crear otra.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.GetAsync(new GetInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">GetSiatStatusAsync</a>(GetSiatStatusInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Pregunta al SIAT por la factura y actualiza su `status`. Útil cuando el resultado de la emisión no fue claro.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.GetSiatStatusAsync(new GetSiatStatusInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `GetSiatStatusInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">AnnulAsync</a>(AnnulRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Anula una factura emitida. `codigoMotivo` sale del catálogo `motivosAnulacion` (`catalogs.getEmissionBootstrap`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.AnnulAsync(new AnnulRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `AnnulRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">RevertAnnulAsync</a>(RevertAnnulInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Deja sin efecto la anulación de una factura `CANCELLED`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.RevertAnnulAsync(new RevertAnnulInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `RevertAnnulInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">DownloadXmlAsync</a>(DownloadXmlInvoicesRequest { ... }) -> WithRawResponseTask&lt;Stream&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

XML firmado de la factura. Si aún no existe responde 409; consulta la factura y vuelve a intentar. No vuelvas a emitir.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.DownloadXmlAsync(new DownloadXmlInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `DownloadXmlInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/SupaySdk/Invoices/InvoicesClient.cs">DownloadPdfAsync</a>(DownloadPdfInvoicesRequest { ... }) -> WithRawResponseTask&lt;Stream&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Representación imprimible de la factura, lista para enviar al cliente.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Invoices.DownloadPdfAsync(new DownloadPdfInvoicesRequest { Id = "id" });
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `DownloadPdfInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

