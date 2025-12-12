# SIGC – Sistema Integral de Gestión Comercial

**Aplicación web desarrollada con PHP (PDO) y MySQL/MariaDB para administrar procesos esenciales de un negocio: clientes, proveedores, productos, compras y ventas.**

**Autor:** Raúl Alejandro Beltrán Callejas  
**Contacto:** rbeltrancallejas@gmail.com


## Índice

- [Acerca del Proyecto](#acerca-del-proyecto)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Tecnologías Utilizadas](#tecnologías-utilizadas)
- [Requisitos Previos](#requisitos-previos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Módulos del Sistema](#módulos-del-sistema)
- [Autenticación](#autenticación)
- [Subir a GitHub](#subir-a-github)
- [Buenas Prácticas](#buenas-prácticas)


## Acerca del Proyecto

Este sistema fue diseñado para facilitar la gestión comercial de pequeños y medianos negocios. Incluye operaciones completas de creación, lectura, actualización y eliminación (CRUD) para cada módulo, con una estructura modular que permite escalabilidad y mantenimiento sencillo.

El proyecto utiliza conexión centralizada mediante PDO, lo que garantiza seguridad contra inyecciones SQL y facilita el manejo de errores. La interfaz está construida con Bootstrap para ofrecer una experiencia responsive y moderna.


## Estructura del Proyecto

```
ProyectoWeb/
│
├── config/
│   └── config.php                # Conexión PDO a la BD
│
├── modules/
│   ├── clientes/
│   │   ├── createcliente.php
│   │   ├── readcliente.php
│   │   ├── updatecliente.php
│   │   └── deletecliente.php
│   │
│   ├── proveedores/
│   │   ├── createproveedor.php
│   │   ├── readproveedor.php
│   │   ├── updateproveedor.php
│   │   └── deleteproveedor.php
│   │
│   ├── productos/
│   │   ├── createproducto.php
│   │   ├── readproducto.php
│   │   ├── updateproducto.php
│   │   └── deleteproducto.php
│   │
│   ├── compras/
│   │   ├── createcompra.php
│   │   ├── readcompras.php
│   │   ├── updatecompra.php
│   │   └── deletecompra.php
│   │
│   └── ventas/
│       ├── createventas.php
│       ├── readventas.php
│       ├── updateventas.php
│       └── deleteventas.php
│
├── views/
│   ├── header.php
│   ├── footer.php
│   └── dashboard.php
│
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── procesar_login.php
│
├── sql/                      # Script SQL
│   └── crudphp1.sql  
│   └── erd.png               # Diagrama erd de la base de datos
│
├── index.php                 # Punto de entrada
└── README.md                 # Documentación
```


## Tecnologías Utilizadas

El sistema está construido sobre las siguientes tecnologías:

**Backend:** PHP 7.4 o superior con PDO para manejo seguro de base de datos

**Base de Datos:** MySQL o MariaDB, gestionada a través de phpMyAdmin

**Frontend:** HTML5, CSS3 y Bootstrap 5 mediante CDN para una interfaz responsive

**Servidor Local:** XAMPP que incluye Apache y MySQL

**Control de Versiones:** Git para seguimiento de cambios y GitHub para almacenamiento remoto


## Requisitos Previos

Antes de comenzar con la instalación, asegúrate de contar con:

- XAMPP instalado en tu sistema (incluye Apache, MySQL y PHP)
- Un navegador web moderno
- Git instalado (opcional, pero recomendado para control de versiones)


## Instalación

### Paso 1: Obtener el proyecto

Puedes clonar el repositorio desde GitHub o copiar manualmente la carpeta del proyecto. Si optas por clonar:

```bash
cd C:\xampp\htdocs
git clone https://github.com/TU_USUARIO/ProyectoWeb.git
```

Si prefieres copiar manualmente, simplemente coloca la carpeta `ProyectoWeb` dentro de `C:\xampp\htdocs\`.

### Paso 2: Iniciar los servicios

Abre el panel de control de XAMPP e inicia los módulos de Apache y MySQL. Ambos deben estar en estado "Running" antes de continuar.

### Paso 3: Configurar la base de datos

Accede a phpMyAdmin en tu navegador visitando `http://localhost/phpmyadmin`. Crea una nueva base de datos llamada `crudphp`, selecciónala y dirígete a la pestaña "Importar". Allí selecciona el archivo `crudphp1.sql` ubicado en la carpeta `sql/` del proyecto y ejecuta la importación.

**Sobre el archivo SQL:** El archivo `crudphp1.sql` contiene tanto la estructura completa de la base de datos (DDL - Data Definition Language) como datos de prueba iniciales. Incluye:

- Definición de todas las tablas (clientes, proveedores, productos, compras, ventas, usuarios)
- Relaciones de llaves foráneas entre tablas
- Registros de ejemplo para pruebas
- Dos usuarios predefinidos para acceso inicial:
  - **Admin:** correo `admin@hotmail.com` / contraseña: `admin123`
  - **Secretaria:** correo `secretaria1@gmail.com` / contraseña: `secretaria123`

> **Nota importante:** Si ya tienes una base de datos con ese nombre y deseas reemplazarla, primero exporta un respaldo por seguridad, luego elimina la base existente y procede con la importación. Las contraseñas están hasheadas con `password_hash()` de PHP.

### Paso 4: Acceder al sistema

Una vez completados los pasos anteriores, abre tu navegador y visita:

```
http://localhost/ProyectoWeb/
```

El sistema te redirigirá al dashboard o al login según la configuración de sesiones.


## Configuración

### Conexión a la base de datos

El archivo `config/db.php` centraliza la conexión a la base de datos. Verifica que las credenciales coincidan con tu configuración local:

```php
<?php
// config/db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crudphp";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

### Manejo de rutas

Para evitar problemas con las rutas relativas, el proyecto utiliza `__DIR__` para generar rutas absolutas relativas al archivo actual.

Por ejemplo, si un archivo está en `modules/clientes/readcliente.php` y necesita incluir la conexión a la base de datos:

```php
require_once __DIR__ . "/../../config/db.php";
include_once __DIR__ . "/../../views/header.php";
include_once __DIR__ . "/../../views/footer.php";
```

Para archivos en la carpeta `auth/`:

```php
require_once __DIR__ . "/../config/db.php";
```

Y para archivos en `views/`:

```php
require_once __DIR__ . "/../config/db.php";
```


## Módulos del Sistema

El sistema incluye cinco módulos principales que cubren las operaciones esenciales de un negocio:

**Clientes:** Gestiona la información de tus clientes, incluyendo datos de contacto y detalles relevantes para las transacciones comerciales.

**Proveedores:** Administra el catálogo de proveedores con los que trabajas, facilitando el seguimiento de compras y relaciones comerciales.

**Productos:** Mantén actualizado tu inventario con información detallada de cada producto, incluyendo precios, descripciones y disponibilidad.

**Compras:** Registra todas las adquisiciones realizadas a proveedores, permitiendo un control efectivo del inventario entrante.

**Ventas:** Documenta las transacciones con clientes, generando un historial completo de las operaciones comerciales.

Cada módulo cuenta con operaciones completas de creación, lectura, actualización y eliminación, accesibles a través de una interfaz intuitiva.


## Autenticación

El sistema implementa un flujo de autenticación seguro basado en sesiones PHP y validación de contraseñas hasheadas.

### Proceso de inicio de sesión

El usuario ingresa sus credenciales en `auth/login.php`. El formulario envía los datos a `auth/procesar_login.php`, donde se valida la información contra la base de datos utilizando prepared statements. Si las credenciales son correctas, se establece una sesión y el usuario es redirigido al dashboard.

```php
// auth/procesar_login.php
require_once __DIR__ . "/../config/db.php";
session_start();

$correo = $_POST['correo'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = :correo");
$stmt->execute(['correo' => $correo]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($password, $usuario['password'])) {
    $_SESSION['usuario'] = $usuario;
    header('Location: ../views/dashboard.php');
} else {
    header('Location: login.php?error=1');
}
```

### Cierre de sesión

Para cerrar sesión, el usuario accede a `auth/logout.php`, donde se destruyen las variables de sesión y se redirige al login.


## Subir a GitHub

### Crear el repositorio

Inicia sesión en GitHub y crea un nuevo repositorio. Puedes nombrarlo `ProyectoWeb` o `SIGC`. Elige la visibilidad que prefieras (público o privado) y evita agregar archivos README o .gitignore al crear el repositorio para facilitar el primer push.

### Conectar tu proyecto local

Abre Git Bash en la carpeta de tu proyecto y ejecuta los siguientes comandos:

```bash
# Navegar a la carpeta del proyecto
cd /c/xampp/htdocs/ProyectoWeb

# Inicializar el repositorio Git
git init

# Agregar todos los archivos al staging
git add .

# Crear el primer commit
git commit -m "Initial commit: SIGC - Sistema Integral de Gestión Comercial"

# Renombrar la rama principal a main
git branch -M main

# Conectar con el repositorio remoto
git remote add origin https://github.com/TU_USUARIO/ProyectoWeb.git

# Subir los archivos
git push -u origin main
```

Recuerda reemplazar `TU_USUARIO` con tu nombre de usuario de GitHub.

### Clonar en otra máquina

Si necesitas trabajar en el proyecto desde otro equipo:

```bash
git clone https://github.com/TU_USUARIO/ProyectoWeb.git
mv ProyectoWeb /c/xampp/htdocs/
```

Luego sigue los pasos de instalación para configurar la base de datos y el archivo de conexión.


## Buenas Prácticas

### Seguridad

Utiliza siempre prepared statements con PDO para prevenir inyecciones SQL. Valida y sanitiza todas las entradas del usuario antes de procesarlas. Para el manejo de contraseñas, usa exclusivamente `password_hash()` al almacenar y `password_verify()` al validar. Implementa `session_regenerate_id()` después de un login exitoso para prevenir secuestro de sesiones.

### Manejo de código

Mantén la separación de responsabilidades siguiendo patrones como MVC. Usa rutas absolutas con `__DIR__` para evitar problemas de inclusión de archivos. Comenta tu código de manera clara y maneja errores utilizando bloques try-catch para una depuración más efectiva.

### Base de datos

Realiza respaldos regulares de tu base de datos antes de cambios importantes. Utiliza transacciones para operaciones que involucren múltiples queries relacionadas. Asegúrate de normalizar correctamente tus tablas para evitar redundancia de datos.

### Control de versiones

Haz commits frecuentes con mensajes descriptivos que expliquen claramente los cambios realizados. Crea un archivo `.gitignore` para excluir archivos sensibles como `config/db.php` con credenciales reales. Considera usar branches para desarrollar nuevas funcionalidades sin afectar la rama principal.


## Solución de Problemas

**Error de conexión a la base de datos:** Verifica que MySQL esté corriendo en XAMPP. Revisa que las credenciales en `config/db.php` sean correctas y confirma que la base de datos `crudphp` exista en phpMyAdmin.

**Error al importar el SQL:** Si recibes un mensaje de "tabla ya existe", primero exporta un respaldo de tu base de datos actual, luego elimina la base `crudphp` y vuelve a importar el archivo `crudphp1.sql`.

**Errores de archivo no encontrado:** Verifica que las rutas en tus archivos `require_once` e `include_once` sean correctas. Recuerda usar `__DIR__` para generar rutas absolutas relativas.


## Contacto

Si tienes dudas, sugerencias o necesitas soporte, puedes contactarme:

**Raúl Alejandro Beltrán Callejas**  
📧 rbeltrancallejas@gmail.com



## *Desarrollado con dedicación para facilitar la gestión comercial de negocios* ##