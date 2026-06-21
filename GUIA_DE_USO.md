# Guía de uso - 5 proyectos de práctica

Proyectos: **academia**, **biblioteca**, **clinica**, **gimnasio**, **restaurante**.
Todos comparten la misma base técnica: PHP puro + PDO (consultas preparadas) + MySQL + sesiones + CSS propio + JavaScript con `defer`.

Cada proyecto tiene:
- **Página de inicio (landing)** pública: al abrir el proyecto NO te lleva directo al login.
- **Dos tipos de usuario (roles):**
  - **Administrador:** gestiona el contenido (CRUD completo de la entidad principal).
  - **Usuario normal:** ve el catálogo disponible y gestiona lo suyo (sus inscripciones / préstamos / citas / reservas).
- **Rutas automáticas:** funciona igual en XAMPP local y en un servidor real (Plesk), sin tocar el código.

---

## 1. Requisitos

- XAMPP con **Apache** y **MySQL** arrancados (para trabajar en local).
- La carpeta `Projeler` dentro de `C:\xampp\htdocs\`.

---

## 2. Importar la base de datos (uno por proyecto)

Cada proyecto tiene su `\<proyecto\>/sql/base_datos.sql`.

**phpMyAdmin:** `http://localhost/phpmyadmin` → Importar → elegir el `.sql` → Continuar.

**Consola:**
```
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\Projeler\academia\sql\base_datos.sql
```

Bases de datos: `academia_db`, `biblioteca_db`, `clinica_db`, `gimnasio_db`, `restaurante_db`.

---

## 3. Abrir cada proyecto (verás la LANDING, no el login)

| Proyecto    | URL de inicio (landing)                       |
|-------------|-----------------------------------------------|
| Academia    | http://localhost/Projeler/academia/           |
| Biblioteca  | http://localhost/Projeler/biblioteca/         |
| Clínica     | http://localhost/Projeler/clinica/            |
| Gimnasio    | http://localhost/Projeler/gimnasio/           |
| Restaurante | http://localhost/Projeler/restaurante/        |

Desde la landing usas los botones **Iniciar sesión** / **Crear cuenta**.

---

## 4. Usuarios de prueba (ya vienen en el SQL)

| Rol            | Email              | Contraseña | Puede hacer                                  |
|----------------|--------------------|------------|----------------------------------------------|
| Administrador  | admin@test.com     | 123456     | CRUD completo de la entidad principal        |
| Usuario normal | usuario@test.com   | 123456     | Ver catálogo y gestionar lo suyo             |

> Los usuarios que se **registran** desde la web se crean como **usuario normal**.
> Para tener más administradores, cambia su `rol` a `admin` en la tabla `usuarios`.

---

## 5. Qué hace cada proyecto

| Proyecto    | CRUD (solo admin) | Módulo del usuario | Regla principal                                              |
|-------------|-------------------|--------------------|-------------------------------------------------------------|
| Academia    | Cursos            | Inscripciones      | No inscribirse dos veces al mismo curso                      |
| Biblioteca  | Libros            | Préstamos          | Al prestar el libro pasa a no disponible; al devolver vuelve |
| Clínica     | Médicos           | Citas              | Un médico no tiene dos citas en la misma fecha y hora        |
| Gimnasio    | Actividades       | Reservas           | No reservar dos veces la misma actividad                     |
| Restaurante | Mesas             | Reservas           | Una mesa no se reserva dos veces en la misma fecha y hora    |

---

## 6. Estructura de carpetas (igual en los 5)

```
<proyecto>/
├── index.php                    (LANDING: pagina de inicio publica)
├── .htaccess                    (pagina por defecto + sin listado de carpetas)
├── config/database.php          (conexion PDO + deteccion automatica de URL)
├── includes/                    (header, footer, navbar, mensajes,
│                                 auth_guard = sesion, admin_guard = solo admin)
├── public/                      (login, registro, logout, panel, index)
│   ├── <modulo_principal>/      (CRUD: listar, crear, editar, eliminar) -> SOLO ADMIN
│   └── <modulo_secundario>/     (catalogo + acciones del usuario)
├── src/auth/                    (procesar_login, procesar_registro)
├── src/repositorios/            (clases con las consultas PDO)
├── assets/css/estilos.css       (CSS propio, clases en español)
├── assets/js/app.js             (JavaScript con defer)
└── sql/base_datos.sql           (esquema + datos de prueba)
```

---

## 7. Subir a un servidor real (Plesk)

Las rutas se detectan solas, así que solo tienes que:

1. **Crear la base de datos** en Plesk (Bases de datos → Añadir) e **importar** el `sql/base_datos.sql`.
2. **Editar `config/database.php`** y poner los datos reales:
   - `DB_HOST` (normalmente `localhost`), `DB_NOMBRE`, `DB_USUARIO`, `DB_PASSWORD`.
   - NO hace falta tocar las URLs: se calculan automáticamente.
3. **Subir los archivos** del proyecto por FTP/Administrador de archivos.

Tienes dos formas de colocarlo en Plesk, las dos funcionan:

- **(A) El proyecto como sitio raíz:** sube el CONTENIDO de la carpeta del proyecto
  (index.php, config, includes, public, ...) dentro de `httpdocs`.
  La web se abre en `https://tudominio.com/` y muestra la landing.
- **(B) El proyecto en una subcarpeta:** sube la carpeta entera (p. ej. `httpdocs/academia/`).
  La web se abre en `https://tudominio.com/academia/`.

En ambos casos los enlaces, el login, el panel y los assets funcionan sin cambios,
porque `config/database.php` detecta la ruta automaticamente a partir del **nombre
de la carpeta** del proyecto dentro de la URL.

**Ejemplo real:** subiendo a `httpdocs/academia` y abriendo
`https://tudominio.com/academia/` -> se detecta `URL_RAIZ = /academia/` y todo
(CSS, JS, login, panel) carga bien.

**Si en algun servidor fallara la deteccion**, abre `config/database.php` y
descomenta la linea de la ruta manual, poniendo tu carpeta:
```php
$URL_RAIZ_MANUAL = '/academia/';
```

> Consejo de seguridad: en producción crea un usuario de MySQL propio (no `root`)
> con contraseña, y ponlo en `config/database.php`.

### Proteccion de archivos (acceso directo por URL)

Cada proyecto incluye archivos `.htaccess` que **bloquean (error 403)** el acceso
directo escribiendo la URL a las carpetas sensibles:

- `config/`  (datos de conexion a la base de datos)
- `sql/`     (copia de la base de datos)
- `includes/`
- `src/repositorios/`

Las paginas de `public/` y `src/auth/` siguen accesibles (son las que se usan),
y PHP puede seguir incluyendo los archivos protegidos con `require` sin problema.

> **Sobre el CSS y el JS:** los archivos de `assets/` (estilos.css, app.js) **no se
> pueden bloquear**, porque el navegador los descarga con la misma URL para poder
> mostrar la pagina con estilos. Es normal y no es un fallo de seguridad: el CSS y
> el JS de cualquier web son publicos (no contienen contraseñas ni datos privados).

---

## 8. Notas técnicas

- Páginas privadas protegidas con sesiones (`includes/auth_guard.php`).
- Páginas de gestión protegidas además por rol (`includes/admin_guard.php`).
- Contraseñas con `password_hash` / `password_verify`.
- Todas las consultas usan **PDO con parámetros preparados** (`?`).
- CSS propio sin Bootstrap; clases en español
  (`contenedor-principal`, `caja-login`, `boton-principal`, `tarjeta-resumen`,
  `formulario-login`, `tabla-datos`, `portada`, `tarjeta-portada`, ...).
- JavaScript cargado con `defer` y **sin** eventos de carga del DOM.
