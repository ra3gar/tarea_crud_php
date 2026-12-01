# Estructura de carpetas y archivos

> **Diagrama**: `DOCUMENTACION/recursos/diagramas/07-arbol-directorios.png`
> muestra este mismo arbol marcando que es publico y que es privado.

```
Tarea_CRUD_PHP/
├── app/                      La aplicacion (NO accesible por el navegador)
│   ├── autoload.php          Carga automatica de clases
│   ├── Router.php            Enrutador
│   ├── Funciones/
│   │   └── funciones.php     Ayudas: enlaces, escape, CSRF, permisos, db()
│   ├── Controladores/        Controladores
│   ├── Modelos/              Modelos (SQL con PDO)
│   ├── Servicios/            PdfExporter y ExcelExporter
│   └── Vistas/               Vistas (HTML)
├── config/
│   ├── config.php            De donde salen las credenciales
│   └── preguntas.php         Lista unica de preguntas de seguridad (PREGUNTAS_SEGURIDAD)
├── database/                 Esquema, migraciones y seeds
├── docker/
│   └── apache.conf           Apache sirve solo public/
├── DOCUMENTACION/            Manuales en Word/PDF, diagramas y capturas
│   ├── MANUAL_TECNICO_CRUD_INVENTARIO.docx
│   ├── MANUAL_DE_USUARIO_CRUD_INVENTARIO.docx
│   ├── GUIA_RAPIDA_CRUD_INVENTARIO.pdf
│   ├── recursos/
│   │   ├── capturas/         Capturas reales de la aplicacion
│   │   └── diagramas/        Diagramas de arquitectura, MVC, ER y Docker
│   └── _archivo/             Documentacion de la version anterior (ver su LEEME.md)
├── DOCUMENTACION_MD/         Documentacion oficial local (excluida de git; ver .gitignore)
│   ├── guia-instalacion.html Manual de instalacion y uso
│   ├── guia-lectura.html     Guia de lectura del codigo
│   ├── ARQUITECTURA.md       MVC, flujo, permisos, reglas de negocio
│   ├── BASE_DATOS.md         Tablas, FK, consultas, historial de cambios
│   ├── DOCKER.md             Servicios, puertos, volumenes, variables
│   ├── ESTRUCTURA.md         Este archivo
│   ├── GUIA_CODIGO.md        Clases, funciones, metodos y validaciones
│   ├── INSTALACION.md        Puesta en marcha paso a paso
│   ├── SEGURIDAD.md          Medidas de seguridad y lo que no implementa
│   └── AUDITORIA/            Informes de auditoria y correcciones
├── public/                   RAIZ WEB: lo unico que el navegador alcanza
│   ├── index.php             Front controller
│   ├── .htaccess             URLs limpias (opcional)
│   └── assets/               CSS y fuentes locales
├── routes/
│   └── web.php               Tabla de rutas y permisos
├── .env.example              Plantilla de la clave local
├── apache-deny.conf          Niega servir archivos sensibles
├── docker-compose.yml        Los tres servicios
├── Dockerfile                Imagen PHP + Apache + drivers
├── secrets.example.php       Plantilla alternativa a .env
└── README.md                 Punto de entrada
```

## Por que `app/` esta fuera de `public/`

Apache tiene como raiz web `public/` (ver `docker/apache.conf`). Los archivos de
`app/`, `config/` y `secrets.php` no estan en esa carpeta, asi que **no se
pueden pedir por URL**. No depende de una regla que alguien pueda desactivar:
simplemente no estan en el camino.

## Archivo por archivo

### Raiz web — `public/`
| Archivo | Que hace |
|---|---|
| `index.php` | Front controller: sesion, ayudas, CSRF, despacho |
| `.htaccess` | Si hay `mod_rewrite`, permite URLs sin `index.php`. Si no, se ignora |
| `assets/css/bootstrap.min.css` | Bootstrap 5.3.3 local (sin CDN) |
| `assets/css/estilo.css` | Estilos propios |
| `assets/fonts/` | Inter y Space Grotesk locales + `fuentes.css` |

### Aplicacion — `app/`
| Archivo | Que hace |
|---|---|
| `autoload.php` | `App\X\Y` -> `app/X/Y.php` |
| `Router.php` | Tabla de rutas, comparacion por segmentos, permisos |
| `Funciones/funciones.php` | 12 funciones en 4 grupos (enlaces, seguridad, permisos, datos/MVC) |
| `Controladores/AuthController.php` | Login, registro, recuperacion, logout |
| `Controladores/ProductoController.php` | CRUD de productos y tablero |
| `Controladores/CategoriaController.php` | Listar, crear y borrar categorias |
| `Controladores/UsuarioController.php` | Gestion de usuarios (solo admin) |
| `Controladores/ExportarController.php` | Exportacion a PDF y Excel |
| `Modelos/Producto.php` | Consultas de productos, filtros y metricas |
| `Modelos/Categoria.php` | Consultas de categorias |
| `Modelos/Usuario.php` | Consultas de usuarios y recuperacion |
| `Servicios/PdfExporter.php` | Genera PDFs con Dompdf |
| `Servicios/ExcelExporter.php` | Genera hojas Excel con PhpSpreadsheet |
| `Vistas/layouts/header.php` | Cabecera, menu y avisos |
| `Vistas/layouts/footer.php` | Pie y cierre del HTML |
| `Vistas/productos/_campos.php` | Campos compartidos por crear y editar |
| `Vistas/productos/index.php` | Listado + tablero + filtros |
| `Vistas/productos/crear.php` · `editar.php` · `eliminar.php` | Formularios |
| `Vistas/categorias/index.php` | Lista y alta de categorias |
| `Vistas/auth/login.php` · `registro.php` · `recuperar.php` | Pantallas de acceso |
| `Vistas/usuarios/index.php` · `crear.php` · `editar.php` | Panel de usuarios |
| `Vistas/exportar/` | Plantillas HTML que Dompdf convierte a PDF |

### Base de datos — `database/`
| Archivo | Que hace |
|---|---|
| `schema.sql` | Crea base, tablas, FK y datos de prueba. ATENCION: contiene DROP TABLE |
| `migracion-01-usuarios-roles.sql` | Migracion de usuarios y roles |
| `migracion-02-fk-categoria.sql` | Migracion de la clave foranea de categoria |
| `seed-categorias.sql` | Categorias iniciales |
