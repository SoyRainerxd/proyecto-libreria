# Librería Online — Proyecto Final (Programación Web)

Portal web en PHP + MySQL (PDO) + Bootstrap que permite consultar el listado de libros y autores,
y enviar mensajes a través de un formulario de contacto.

## Estructura del proyecto
```
proyecto-libreria/
├── config/
│   └── conexion.php      # Conexión PDO a la base de datos
├── includes/
│   ├── header.php        # Encabezado y menú (Bootstrap)
│   └── footer.php        # Pie de página
├── css/
│   └── estilo.css        # Estilos personalizados
├── js/
│   └── script.js         # Validación del formulario de contacto
├── sql/
│   ├── dblibreria.sql    # Base de datos original proporcionada
│   └── contacto.sql      # Script para crear la tabla "contacto"
├── index.php              # Página de inicio
├── libros.php              # Listado de libros
├── autores.php             # Listado de autores
└── contacto.php             # Formulario de contacto
```

## 1. Importar la base de datos
1. Crea una base de datos llamada `dblibreria` en tu servidor MySQL (por ejemplo, desde phpMyAdmin).
2. Importa el archivo `sql/dblibreria.sql`.
3. Luego importa `sql/contacto.sql` (crea la tabla que guarda los mensajes del formulario).

## 2. Configurar la conexión
Edita `config/conexion.php` y coloca los datos de tu servidor MySQL (host, usuario, contraseña):
```php
$host   = "localhost";
$dbname = "dblibreria";
$user   = "root";
$pass   = "";
```
Si usas un hosting gratuito, estos datos te los da el panel del hosting (cPanel u otro).

## 3. Probar en local (opcional, con XAMPP/MAMP/Laragon)
1. Copia la carpeta `proyecto-libreria` dentro de `htdocs` (XAMPP) o `www` (MAMP).
2. Inicia Apache y MySQL.
3. Abre `http://localhost/proyecto-libreria/` en el navegador.

## 4. Publicar en un servidor remoto gratuito (Entregable 1)
La tarea pide un hosting gratuito **diferente a Replit y CodeSandbox**. Algunas opciones típicas:
- InfinityFree
- 000webhost
- AwardSpace

Pasos generales:
1. Crea una cuenta en el hosting elegido.
2. Crea una base de datos MySQL desde su panel (cPanel) y anota host, usuario, contraseña y nombre de la BD.
3. Importa `sql/dblibreria.sql` y `sql/contacto.sql` usando phpMyAdmin del hosting.
4. Actualiza `config/conexion.php` con los datos reales que te dio el hosting.
5. Sube todos los archivos del proyecto por FTP o el administrador de archivos del panel, dentro de la carpeta pública (`public_html` o `htdocs`).
6. Verifica que el sitio cargue correctamente y que las 3 páginas (libros, autores, contacto) funcionen.
7. Copia el enlace público de tu sitio — ese es tu **primer entregable**.

## 5. Publicar el código fuente en GitHub (Entregable 2)
```bash
git init
git add .
git commit -m "Proyecto final - Librería Online"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/TU-REPOSITORIO.git
git push -u origin main
```
Copia el enlace del repositorio — ese es tu **segundo entregable**.

## Requerimientos cumplidos
- ✅ HTML, CSS, JavaScript, PHP y MySQL combinados.
- ✅ Bootstrap 5 como plantilla base.
- ✅ Portal 100% en español.
- ✅ Página con listado de todos los libros.
- ✅ Página con listado de todos los autores.
- ✅ Página con formulario de contacto.
- ✅ Tabla `contacto` (id, fecha, correo, nombre, asunto, comentario).
- ✅ El formulario guarda los datos en la tabla `contacto`.
- ✅ Todas las conexiones y consultas usan **PDO**.
- ✅ Uso de `foreach`, `count()`, método `POST`.
