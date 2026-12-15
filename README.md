# Supay Docs

Documentación de Supay para `docs.supay.dev`, construida con Fern. Las guías están en español y siguen el recorrido de configuración → sandbox → emisión → consulta.

## Contenido

- **Inicio:** accesos a las guías y los nueve grupos de documentos.
- **Guías:** empresa, claves de acceso, emisión, consulta, anulación y contingencia.
- **Sectores:** Compra-Venta, Servicios Básicos, Alquiler de Bienes Inmuebles, Seguros, Hospitales/Clínicas, Exportación de Servicios, Hoteles, Sectores Educativos y Notas de Crédito-Débito (24 y 47).
- **Sandbox:** configuración del ambiente `PILOTO` y lista de pruebas.
- **SDK:** estado del cliente TypeScript y ejemplos de uso.

## Estructura

```text
fern/
  docs.yml                   # Navegación, tema y redirecciones
  style.css                  # Estilos compartidos y portada adaptable
  docs/pages/                # Guías MDX
  assets/                    # Identidad visual
  fonts/                     # Fuentes locales
  fern.config.json           # Organización y versión de Fern
  generators.yml             # Configuración de los 7 SDKs
  supay-v1.openapi.yml       # Contrato canónico de la API (fuente de docs y SDKs)
sdks/                        # SDKs generados; no editar a mano
  typescript/ python/ go/ java/ dotnet/ ruby/ php/
scripts/generate-sdks.sh     # Regenera los SDKs
```

## Revisar los cambios

Con Fern CLI instalado:

```bash
fern check
fern docs broken-links
fern docs dev
```

La vista previa muestra la documentación local. Revisa portada, sectores, sandbox, navegación, ejemplos y presentación en móvil y en los temas claro/oscuro.

La documentación usa `PILOTO` para las pruebas. La URL de la API depende de la instancia; el contrato local usa `http://localhost:8081`. El ambiente SIAT se configura en la empresa.

## SDKs

Hay 7 SDKs oficiales generados con Fern desde `fern/supay-v1.openapi.yml`. En todos el cliente se llama `Supay`:

| Lenguaje | Paquete | Uso |
| --- | --- | --- |
| TypeScript | `supay` (npm) | `import { Supay } from "supay"` → `new Supay()` |
| Python | `supay` (PyPI) | `from supay import Supay` → `Supay()` |
| Go | `github.com/supay8/supay-go` | `client.New()` → `*client.Supay` |
| Java | `dev.supay:supay` (Maven) | `Supay.builder().build()` |
| .NET | `Supay` (NuGet) | `using SupaySdk;` → `new Supay()` |
| Ruby | `supay` (RubyGems) | `require "supay"` → `Supay.new` |
| PHP | `supay/supay` (Composer) | `use Supay\Supay;` → `new Supay()` |

Cada carpeta de `sdks/` es un proyecto completo (manifiesto, tests y CI). Para regenerarlos tras cambiar el contrato (requiere Docker):

```bash
./scripts/generate-sdks.sh            # los 7
./scripts/generate-sdks.sh ts python  # solo algunos
SDK_VERSION=1.0.0 ./scripts/generate-sdks.sh
```

Para corregir un nombre de método, una descripción o un ejemplo, cambia el spec (`x-fern-sdk-method-name`, `description`, `x-fern-examples`), no el código generado.

Los generadores usan las últimas versiones públicas (imágenes `fernapi/*`). Las versiones mayores más nuevas y `sdk-config.yml` requieren Fern Enterprise.

## Ejemplos de código

Cada ejemplo de la documentación se muestra en 8 pestañas: cURL, TypeScript, Python, Go, Java, .NET, Ruby y PHP. No se escriben a mano: se generan desde `scripts/docs-snippets/examples.yml` y el contrato OpenAPI.

En las páginas, cada ejemplo va entre dos marcadores y el script reemplaza lo que haya entre ellos:

```mdx
{/* <snippet emit-basic> */}
{/* </snippet> */}
```

```bash
python3 scripts/docs-snippets/generate.py           # actualiza las páginas
python3 scripts/docs-snippets/generate.py --check   # falla si alguna quedó desactualizada
python3 scripts/docs-snippets/verify.py             # ejecuta cada ejemplo en los 7 SDKs
```

`verify.py` compila y ejecuta cada ejemplo contra un servidor de prueba y comprueba que la petición (método, ruta, query, cuerpo y API key) sea la misma que la del cURL. Necesita Go, Node.js, Python y Docker. Ejecútalo después de regenerar los SDKs o de cambiar `examples.yml`.

## Publicación

La vista previa local no publica cambios. Usa el flujo de publicación de la organización Supay en Fern para actualizar `docs.supay.dev`.
