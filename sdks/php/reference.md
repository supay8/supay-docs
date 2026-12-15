# Reference
## system
<details><summary><code>$client-&gt;system-&gt;health() -> ?HealthStatus</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->system->health();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>$client-&gt;branches-&gt;list($request) -> ?BranchList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->branches->list(
    new ListBranchesRequest([]),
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

**$companyId:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;branches-&gt;create($request) -> ?Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->branches->create(
    new CreateBranchRequest([
        'companyId' => 'companyId',
        'name' => 'name',
    ]),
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

**$companyId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$codigoSucursal:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$name:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$address:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;branches-&gt;get($id) -> ?Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->branches->get(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;branches-&gt;update($id, $request) -> ?Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->branches->update(
    'id',
    new UpdateBranchRequest([]),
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

**$id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$codigoSucursal:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$name:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$address:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$active:** `?bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;branches-&gt;delete($id)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->branches->delete(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>$client-&gt;pos-&gt;list($request) -> ?PointOfSaleList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->pos->list(
    new ListPosRequest([]),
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

**$companyId:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;pos-&gt;create($request) -> ?PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->pos->create(
    new CreatePosRequest([
        'branchId' => 'branchId',
        'name' => 'name',
        'description' => 'description',
    ]),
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

**$branchId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$name:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$description:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$tipoPuntoVenta:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$isActive:** `?bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;pos-&gt;get($id) -> ?PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->pos->get(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;pos-&gt;delete($id)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->pos->delete(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;pos-&gt;update($id, $request) -> ?PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->pos->update(
    'id',
    new UpdatePosRequest([]),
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

**$id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$name:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$description:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$branchId:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$tipoPuntoVenta:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$isActive:** `?bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>$client-&gt;siat-&gt;setup($request) -> ?SetupResult</code></summary>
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

```php
$client->siat->setup(
    new SetupRequest([
        'posId' => 'posId',
    ]),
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

**$posId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;requestCuis($posId) -> ?CuisResult</code></summary>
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

```php
$client->siat->requestCuis(
    'posId',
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

**$posId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;requestCufd($posId) -> ?CufdResult</code></summary>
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

```php
$client->siat->requestCufd(
    'posId',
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

**$posId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;syncCatalogs($posId, $request) -> ?SyncSummary</code></summary>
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

```php
$client->siat->syncCatalogs(
    'posId',
    new SyncCatalogsSiatRequest([]),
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

**$posId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$operation:** `?string` — Sincroniza solo esta operación. Si se omite, sincroniza todo.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;registerEvent($posId, $request) -> ?SignificantEventResult</code></summary>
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

```php
$client->siat->registerEvent(
    'posId',
    new SignificantEventRequest([
        'codigoMotivoEvento' => 1,
        'descripcion' => 'descripcion',
        'cufdEvento' => 'cufdEvento',
        'fechaHoraInicioEvento' => new DateTime('2024-01-15T09:30:00Z'),
        'fechaHoraFinEvento' => new DateTime('2024-01-15T09:30:00Z'),
    ]),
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

**$posId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$codigoMotivoEvento:** `int` 
    
</dd>
</dl>

<dl>
<dd>

**$descripcion:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$cufdEvento:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$fechaHoraInicioEvento:** `DateTime` 
    
</dd>
</dl>

<dl>
<dd>

**$fechaHoraFinEvento:** `DateTime` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;sendPackage($posId, $request) -> ?PackageResult</code></summary>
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

```php
$client->siat->sendPackage(
    'posId',
    new PackageRequest([]),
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

**$posId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$invoiceIds:** `?array` — Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;validatePackage($batchId) -> ?PackageResult</code></summary>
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

```php
$client->siat->validatePackage(
    'batchId',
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

**$batchId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;sendBulk($posId, $request) -> ?PackageResult</code></summary>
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

```php
$client->siat->sendBulk(
    'posId',
    new BulkRequest([]),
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

**$posId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$invoiceIds:** `?array` — Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;validateBulk($batchId) -> ?PackageResult</code></summary>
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

```php
$client->siat->validateBulk(
    'batchId',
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

**$batchId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;listCatalogs() -> ?array</code></summary>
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

```php
$client->siat->listCatalogs();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;siat-&gt;getCatalog($tipo) -> ?SiatCatalogResult</code></summary>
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

```php
$client->siat->getCatalog(
    'tipo',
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

**$tipo:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>$client-&gt;catalogs-&gt;getReadiness($companyId, $request) -> ?CatalogReadiness</code></summary>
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

```php
$client->catalogs->getReadiness(
    'companyId',
    new GetReadinessCatalogsRequest([]),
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

**$companyId:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**$posId:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;catalogs-&gt;searchProducts($companyId, $request) -> ?ProductosSinResult</code></summary>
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

```php
$client->catalogs->searchProducts(
    'companyId',
    new SearchProductsCatalogsRequest([]),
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

**$companyId:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**$codigoActividad:** `?string` — Solo productos de esta actividad.
    
</dd>
</dl>

<dl>
<dd>

**$q:** `?string` — Texto a buscar en la descripción.
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;catalogs-&gt;getEmissionBootstrap($companyId, $request) -> ?EmisionBootstrapResult</code></summary>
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

```php
$client->catalogs->getEmissionBootstrap(
    'companyId',
    new GetEmissionBootstrapCatalogsRequest([]),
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

**$companyId:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**$codigoActividad:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>$client-&gt;invoices-&gt;list($request) -> ?InvoiceList</code></summary>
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

```php
$client->invoices->list(
    new ListInvoicesRequest([]),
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

**$posId:** `?string` — Solo facturas de este punto de venta.
    
</dd>
</dl>

<dl>
<dd>

**$status:** `?string` — Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
    
</dd>
</dl>

<dl>
<dd>

**$q:** `?string` — Busca por número
    
</dd>
</dl>

<dl>
<dd>

**$from:** `?DateTime` — Desde esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**$to:** `?DateTime` — Hasta esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Facturas por página (máximo 200).
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` — Cuántas facturas saltar.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;create($request) -> ?Invoice</code></summary>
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

```php
$client->invoices->create(
    new EmitInvoiceRequest([
        'posId' => 'posId',
        'customer' => new CustomerInput([
            'documentNumber' => 'documentNumber',
            'name' => 'name',
        ]),
    ]),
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

**$request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;emit($request) -> ?Invoice</code></summary>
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

```php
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
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;listSectors() -> ?array</code></summary>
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

```php
$client->invoices->listSectors();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;emitDraft($id) -> ?Invoice</code></summary>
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

```php
$client->invoices->emitDraft(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;get($id, $request) -> ?Invoice</code></summary>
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

```php
$client->invoices->get(
    'id',
    new GetInvoicesRequest([]),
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

**$id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$include_:** `?string` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;getSiatStatus($id, $request) -> ?Invoice</code></summary>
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

```php
$client->invoices->getSiatStatus(
    'id',
    new GetSiatStatusInvoicesRequest([]),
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

**$id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$include_:** `?string` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;annul($id, $request) -> ?Invoice</code></summary>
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

```php
$client->invoices->annul(
    'id',
    new AnnulRequest([]),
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

**$id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$codigoMotivo:** `?int` — Código del motivo de anulación (catálogo `motivosAnulacion`).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;revertAnnul($id) -> ?Invoice</code></summary>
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

```php
$client->invoices->revertAnnul(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;downloadXml($id) -> string</code></summary>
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

```php
$client->invoices->downloadXml(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;invoices-&gt;downloadPdf($id) -> string</code></summary>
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

```php
$client->invoices->downloadPdf(
    'id',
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

**$id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

