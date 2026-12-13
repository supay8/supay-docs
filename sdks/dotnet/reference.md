# Reference
## system
<details><summary><code>client.System.<a href="/src/Supay/System/SystemClient.cs">HealthCheckAsync</a>() -> WithRawResponseTask&lt;HealthStatus&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.System.HealthCheckAsync();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.Branches.<a href="/src/Supay/Branches/BranchesClient.cs">ListAsync</a>(ListBranchesRequest { ... }) -> WithRawResponseTask&lt;BranchList&gt;</code></summary>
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

<details><summary><code>client.Branches.<a href="/src/Supay/Branches/BranchesClient.cs">CreateAsync</a>(CreateBranchRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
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

<details><summary><code>client.Branches.<a href="/src/Supay/Branches/BranchesClient.cs">GetAsync</a>(GetBranchesRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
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

<details><summary><code>client.Branches.<a href="/src/Supay/Branches/BranchesClient.cs">UpdateAsync</a>(UpdateBranchRequest { ... }) -> WithRawResponseTask&lt;Branch&gt;</code></summary>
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

<details><summary><code>client.Branches.<a href="/src/Supay/Branches/BranchesClient.cs">DeleteAsync</a>(DeleteBranchesRequest { ... }) -> WithRawResponseTask</code></summary>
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
<details><summary><code>client.Pos.<a href="/src/Supay/Pos/PosClient.cs">ListAsync</a>(ListPosRequest { ... }) -> WithRawResponseTask&lt;PointOfSaleList&gt;</code></summary>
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

<details><summary><code>client.Pos.<a href="/src/Supay/Pos/PosClient.cs">CreateAsync</a>(CreatePosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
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

<details><summary><code>client.Pos.<a href="/src/Supay/Pos/PosClient.cs">GetAsync</a>(GetPosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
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

<details><summary><code>client.Pos.<a href="/src/Supay/Pos/PosClient.cs">DeleteAsync</a>(DeletePosRequest { ... }) -> WithRawResponseTask</code></summary>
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

<details><summary><code>client.Pos.<a href="/src/Supay/Pos/PosClient.cs">UpdateAsync</a>(UpdatePosRequest { ... }) -> WithRawResponseTask&lt;PointOfSale&gt;</code></summary>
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
<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">SetupAsync</a>(SetupRequest { ... }) -> WithRawResponseTask&lt;SetupResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">RequestCuisAsync</a>(RequestCuisSiatRequest { ... }) -> WithRawResponseTask&lt;CuisResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">RequestCufdAsync</a>(RequestCufdSiatRequest { ... }) -> WithRawResponseTask&lt;CufdResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">SyncCatalogsAsync</a>(SyncCatalogsSiatRequest { ... }) -> WithRawResponseTask&lt;SyncSummary&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">RegisterSignificantEventAsync</a>(SignificantEventRequest { ... }) -> WithRawResponseTask&lt;SignificantEventResult&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Siat.RegisterSignificantEventAsync(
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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">SendPackageAsync</a>(PackageRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">ValidatePackageAsync</a>(ValidatePackageSiatRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">SendBulkAsync</a>(BulkRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">ValidateBulkAsync</a>(ValidateBulkSiatRequest { ... }) -> WithRawResponseTask&lt;PackageResult&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">ListCatalogsAsync</a>() -> WithRawResponseTask&lt;Dictionary&lt;string, SiatCatalogResult&gt;&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Siat.<a href="/src/Supay/Siat/SiatClient.cs">GetCatalogAsync</a>(GetCatalogSiatRequest { ... }) -> WithRawResponseTask&lt;SiatCatalogResult&gt;</code></summary>
<dl>
<dd>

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
<details><summary><code>client.Catalogs.<a href="/src/Supay/Catalogs/CatalogsClient.cs">GetReadinessAsync</a>(GetReadinessCatalogsRequest { ... }) -> WithRawResponseTask&lt;CatalogReadiness&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.GetReadinessAsync(new GetReadinessCatalogsRequest { Id = "id" });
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

<details><summary><code>client.Catalogs.<a href="/src/Supay/Catalogs/CatalogsClient.cs">ListProductosSinAsync</a>(ListProductosSinCatalogsRequest { ... }) -> WithRawResponseTask&lt;ProductosSinResult&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.ListProductosSinAsync(new ListProductosSinCatalogsRequest { Id = "id" });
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

**request:** `ListProductosSinCatalogsRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Catalogs.<a href="/src/Supay/Catalogs/CatalogsClient.cs">GetEmisionBootstrapAsync</a>(GetEmisionBootstrapCatalogsRequest { ... }) -> WithRawResponseTask&lt;EmisionBootstrapResult&gt;</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```csharp
await client.Catalogs.GetEmisionBootstrapAsync(
    new GetEmisionBootstrapCatalogsRequest { Id = "id" }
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

**request:** `GetEmisionBootstrapCatalogsRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">ListAsync</a>(ListInvoicesRequest { ... }) -> WithRawResponseTask&lt;InvoiceList&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">CreateAsync</a>(MinimalInvoiceRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Persiste una factura en estado PENDING sin enviarla al SIAT.
Para crear y emitir en una sola llamada usa `/v1/invoices/emit`.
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
    new MinimalInvoiceRequest
    {
        PosId = "posId",
        Customer = new MinimalInvoiceCustomer { DocumentNumber = "documentNumber", Name = "name" },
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

**request:** `MinimalInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">EmitAsync</a>(MinimalInvoiceRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

ACCEPTED/OBSERVED: respuesta SIAT. OFFLINE: timeout/caída, trae XML
firmado + contingencyEventId. REJECTED: corregir y crear una factura nueva.
No hay Idempotency-Key: ante timeout sin respuesta, concilie consultando
las facturas del POS por fecha antes de reintentar. Si la respuesta trae
`Location` o `error.invoiceId`, la factura ya existe. Sector 30 -> 400.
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
    new MinimalInvoiceRequest
    {
        PosId = "posId",
        Customer = new MinimalInvoiceCustomer { DocumentNumber = "documentNumber", Name = "name" },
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

**request:** `MinimalInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">ListSectorsAsync</a>() -> WithRawResponseTask&lt;IEnumerable&lt;SectorProfile&gt;&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">EmitByIdAsync</a>(EmitByIdInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Emite una factura PENDING ya creada con POST /v1/invoices.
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
await client.Invoices.EmitByIdAsync(new EmitByIdInvoicesRequest { Id = "id" });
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

**request:** `EmitByIdInvoicesRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">GetAsync</a>(GetInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">GetSiatStatusAsync</a>(GetSiatStatusInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">AnnulAsync</a>(AnnulRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">RevertAnnulAsync</a>(RevertAnnulInvoicesRequest { ... }) -> WithRawResponseTask&lt;Invoice&gt;</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">DownloadXmlAsync</a>(DownloadXmlInvoicesRequest { ... }) -> WithRawResponseTask</code></summary>
<dl>
<dd>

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

<details><summary><code>client.Invoices.<a href="/src/Supay/Invoices/InvoicesClient.cs">DownloadPdfAsync</a>(DownloadPdfInvoicesRequest { ... }) -> WithRawResponseTask&lt;Stream&gt;</code></summary>
<dl>
<dd>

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

