# Reference
## system
<details><summary><code>client.system.<a href="src/supay/system/client.py#L26-L48">health</a>() -> HealthStatus</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.system.health()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.branches.<a href="src/supay/branches/client.py#L30-L56">list</a>(...) -> BranchList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.branches.list()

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

**company_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py#L58-L105">create</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.branches.create(
    company_id="companyId",
    name="name",
)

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

**company_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_sucursal:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py#L107-L133">get</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.branches.get(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py#L135-L185">update</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.branches.update(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_sucursal:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py#L187-L212">delete</a>(...)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.branches.delete(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>client.pos.<a href="src/supay/pos/client.py#L30-L56">list</a>(...) -> PointOfSaleList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.pos.list()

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

**company_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py#L58-L110">create</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.pos.create(
    branch_id="branchId",
    name="name",
    description="description",
)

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

**branch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**tipo_punto_venta:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**is_active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py#L112-L138">get</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.pos.get(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py#L140-L165">delete</a>(...)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.pos.delete(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py#L167-L221">update</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.pos.update(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**branch_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**tipo_punto_venta:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**is_active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L37-L68">setup</a>(...) -> SetupResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.setup(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L70-L98">request_cuis</a>(...) -> CuisResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.request_cuis(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L100-L128">request_cufd</a>(...) -> CufdResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.request_cufd(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L130-L167">sync_catalogs</a>(...) -> SyncSummary</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.sync_catalogs(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**operation:** `typing.Optional[str]` — Sincroniza solo esta operación. Si se omite, sincroniza todo.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L169-L236">register_event</a>(...) -> SignificantEventResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment
import datetime

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.register_event(
    pos_id="posId",
    codigo_motivo_evento=1,
    descripcion="descripcion",
    cufd_evento="cufdEvento",
    fecha_hora_inicio_evento=datetime.datetime.fromisoformat("2024-01-15T09:30:00+00:00"),
    fecha_hora_fin_evento=datetime.datetime.fromisoformat("2024-01-15T09:30:00+00:00"),
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_motivo_evento:** `int` 
    
</dd>
</dl>

<dl>
<dd>

**descripcion:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**cufd_evento:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**fecha_hora_inicio_evento:** `datetime.datetime` 
    
</dd>
</dl>

<dl>
<dd>

**fecha_hora_fin_evento:** `datetime.datetime` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L238-L276">send_package</a>(...) -> PackageResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.send_package(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**invoice_ids:** `typing.Optional[typing.List[str]]` — Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L278-L308">validate_package</a>(...) -> PackageResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.validate_package(
    batch_id="batchId",
)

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

**batch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L310-L347">send_bulk</a>(...) -> PackageResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.send_bulk(
    pos_id="posId",
)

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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**invoice_ids:** `typing.Optional[typing.List[str]]` — Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L349-L377">validate_bulk</a>(...) -> PackageResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.validate_bulk(
    batch_id="batchId",
)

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

**batch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L379-L403">list_catalogs</a>() -> SiatCatalogsAll</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.list_catalogs()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py#L405-L433">get_catalog</a>(...) -> SiatCatalogResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.siat.get_catalog(
    tipo="tipo",
)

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

**tipo:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py#L30-L67">get_readiness</a>(...) -> CatalogReadiness</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.catalogs.get_readiness(
    company_id="companyId",
)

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

**company_id:** `str` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**pos_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py#L69-L128">search_products</a>(...) -> ProductosSinResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.catalogs.search_products(
    company_id="companyId",
)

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

**company_id:** `str` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigo_actividad:** `typing.Optional[str]` — Solo productos de esta actividad.
    
</dd>
</dl>

<dl>
<dd>

**q:** `typing.Optional[str]` — Texto a buscar en la descripción.
    
</dd>
</dl>

<dl>
<dd>

**limit:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**offset:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py#L130-L170">get_emission_bootstrap</a>(...) -> EmisionBootstrapResult</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.catalogs.get_emission_bootstrap(
    company_id="companyId",
)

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

**company_id:** `str` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigo_actividad:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L37-L108">list</a>(...) -> InvoiceList</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.list()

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

**pos_id:** `typing.Optional[str]` — Solo facturas de este punto de venta.
    
</dd>
</dl>

<dl>
<dd>

**status:** `typing.Optional[str]` — Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
    
</dd>
</dl>

<dl>
<dd>

**q:** `typing.Optional[str]` — Busca por número
    
</dd>
</dl>

<dl>
<dd>

**from:** `typing.Optional[datetime.datetime]` — Desde esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**to:** `typing.Optional[datetime.datetime]` — Hasta esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**limit:** `typing.Optional[int]` — Facturas por página (máximo 200).
    
</dd>
</dl>

<dl>
<dd>

**offset:** `typing.Optional[int]` — Cuántas facturas saltar.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L110-L196">create</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay, CustomerInput
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.create(
    pos_id="posId",
    customer=CustomerInput(
        document_number="documentNumber",
        name="name",
    ),
)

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

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L198-L307">emit</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay, CustomerInput, InvoiceItemInput
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.emit(
    pos_id="5226da47-74da-4b27-a26d-892c62fa6d26",
    customer=CustomerInput(
        document_type="CI",
        document_number="1234567",
        name="Cliente de prueba",
    ),
    items=[
        InvoiceItemInput(
            sku="PRODUCTO-001",
            description="Producto de prueba",
            codigo_actividad="101010",
            codigo_producto_sin=5113100,
            unidad_medida=58,
            quantity=1,
            price=150,
        )
    ],
    sector="1",
)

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

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L309-L335">list_sectors</a>() -> SectorList</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.list_sectors()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L337-L365">emit_draft</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.emit_draft(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L367-L400">get</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.get(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `typing.Optional[str]` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L402-L435">get_siat_status</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.get_siat_status(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `typing.Optional[str]` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L437-L474">annul</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.annul(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_motivo:** `typing.Optional[int]` — Código del motivo de anulación (catálogo `motivosAnulacion`).
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L476-L504">revert_annul</a>(...) -> Invoice</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.revert_annul(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L506-L536">download_xml</a>(...) -> typing.Iterator[bytes]</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.download_xml(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py#L538-L568">download_pdf</a>(...) -> typing.Iterator[bytes]</code></summary>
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

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.PRODUCTION,
)

client.invoices.download_pdf(
    id="id",
)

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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

