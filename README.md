# PoolManager — Gestión de piscinas inflables

CRUD de **Tiendas** y **Títulos** (catálogo de piscinas inflables y accesorios) hecho con
**PHP 8 orientado a objetos**, **PDO con sentencias preparadas**, **MySQL** y un dashboard en **Bootstrap 5**.

## Estructura

```
poolmanager/
├── assets/            CSS, JS e imágenes del dashboard
├── config/
│   └── database.php   Clase Database (conexión PDO, local/remota)
├── models/
│   ├── Tienda.php     Clase con métodos CRUD para tiendas
│   └── Titulo.php     Clase con métodos CRUD para títulos (piscinas)
├── views/
│   ├── tiendas/       index, crear, editar, eliminar (+ _form)
│   └── titulos/       index, crear, editar, eliminar (+ _form)
├── includes/          header.php (menú lateral), footer.php, helpers.php
├── database/          dblibreria_piscinas.sql
└── index.php          Inicio del dashboard
```

## Arquitectura POO utilizada

- **Database**: encapsula la conexión PDO. Detecta si corre en `localhost` o en el servidor remoto y elige las credenciales.
- **Tienda / Titulo (modelos)**: propiedades **privadas**, constructor que recibe la instancia `PDO`, getters,
  validación de reglas de negocio (`validar()`) y métodos `getAll()`, `getById()`, `create()`, `update()`, `delete()`.
  `Titulo::getPublicadores()` carga los fabricantes para el `<select>` del formulario.
- **Vistas**: cada vista instancia el modelo (`new Tienda($db)`), pide los datos y los pinta con Bootstrap.
- **Seguridad**: todas las consultas usan `prepare()` + `execute()`; salida escapada con `htmlspecialchars`; token CSRF en formularios.

## Instalación local (XAMPP)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\poolmanager`.
2. En phpMyAdmin crea la base de datos `dblibreria` (cotejamiento `utf8mb4_general_ci`).
3. Selecciona `dblibreria` → pestaña **Importar** → sube `database/dblibreria_piscinas.sql`.
4. Abre `http://localhost/poolmanager/`.

## Despliegue en InfinityFree

1. Crea la base de datos en **MySQL Databases** e importa el `.sql` desde phpMyAdmin.
2. Sube los archivos a `htdocs/` con el Online File Manager.
3. Edita en el servidor `config/database.php` (bloque *REMOTAS*) con host, base, usuario y contraseña.
