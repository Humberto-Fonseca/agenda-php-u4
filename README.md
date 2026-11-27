# Agenda de contactos – PHP + MySQL (CRUD)

**Mini Proyecto 2 · Unidad 4 – Programación del lado del servidor con PHP**
**Materia:** Programación Web

## Integrantes

- Humberto Fonseca Morales
- José Jafeth González López
- Roberto Trapella Gutiérrez

## Enlaces

- Sistema publicado: https://fullstack-unidad5.free.nf/
- Repositorio: https://github.com/Humberto-Fonseca/agenda-php-u4

## Descripción

Aplicación web dinámica para gestionar una agenda de contactos. Todas las operaciones se ejecutan en el servidor con PHP, que se conecta a MySQL mediante PDO y sentencias preparadas. Cada contacto tiene nombre, apellido, teléfono, foto, correo, dirección y notas.

## Tecnologías

- PHP 8 (PDO, sesiones, subida de archivos)
- MySQL / MariaDB
- HTML5 + Bootstrap 5 + CSS propio (`css/styles.css`)
- Hosting: InfinityFree

## Funcionalidades (CRUD completo)

| Página | Operación | Descripción |
|---|---|---|
| `index.php` | READ | Listado de contactos y búsqueda por nombre, apellido, teléfono o correo |
| `crear.php` | CREATE (vista) | Formulario de registro con validación HTML5 |
| `guardar.php` | CREATE (lógica) | Valida en el servidor, sube la foto y ejecuta el `INSERT` |
| `ver.php` | READ individual | Detalle de un contacto |
| `editar.php` | UPDATE (vista) | Formulario con los datos actuales |
| `actualizar.php` | UPDATE (lógica) | Valida y ejecuta el `UPDATE`; la foto nueva reemplaza a la anterior |
| `eliminar.php` | DELETE | Confirmación previa (GET) y eliminación por POST |

## Estructura

```
index.php · crear.php · guardar.php · editar.php · actualizar.php · ver.php · eliminar.php
config/db.php                 conexión PDO (las credenciales están en credenciales.php, fuera del repositorio)
includes/header.php, menu.php, footer.php   plantilla común con el menú en todas las páginas
includes/funciones.php        htmlspecialchars, validación, CSRF, mensajes
includes/fotos.php            subida y borrado de fotos
includes/formulario.php       formulario compartido por crear y editar
css/styles.css                estilos propios
archivos/                     fotos de los contactos
database.sql                  tabla contactos
```

## Seguridad

- Todas las consultas usan `prepare()` + `execute()` (prevención de inyección SQL).
- Toda la salida pasa por `htmlspecialchars()` mediante la función `e()`.
- Validación en el cliente (HTML5: `required`, `type`, `pattern`, `maxlength`, `accept`) y en el servidor (PHP).
- Las acciones que modifican datos usan POST con token CSRF; eliminar pide confirmación.
- Los errores de base de datos se registran en el log y el usuario solo ve un mensaje genérico.
- Fotos: se valida el tipo real (JPG, PNG o WEBP) y el tamaño (2 MB); se guardan con nombre aleatorio y `archivos/.htaccess` impide ejecutar scripts.

## Instalación

1. Crear la base de datos e importar `database.sql`.
2. Copiar `config/credenciales.example.php` como `config/credenciales.php` y escribir los datos de conexión.
3. Subir los archivos al servidor (en InfinityFree, dentro de `htdocs/`).
