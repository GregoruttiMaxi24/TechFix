# TechFix

TechFix es un sitio web dinámico desarrollado como proyecto final de la materia **Portales y Comercio Electrónico** de la Escuela Da Vinci.

El sitio está orientado a un servicio técnico de computadoras y permite consultar novedades, conocer los servicios disponibles, realizar contrataciones y gestionar los contenidos desde un panel de administración.

## Funcionalidades

### Usuarios
- Registro e inicio de sesión.
- Cierre de sesión.
- Edición de los datos del perfil.
- Consulta de las contrataciones realizadas.

### Blog
- Listado de publicaciones.
- Visualización del detalle de cada publicación.
- Organización de publicaciones por categorías.
- Administración de publicaciones desde el panel de administración.
- Creación, edición y eliminación de publicaciones.
- Carga de imágenes.

### Servicios y contrataciones
- Consulta de los servicios disponibles.
- Solicitud de contratación de servicios.
- Consulta del historial de contrataciones.
- Cancelación de contrataciones pendientes de pago.

### Administración
- Acceso restringido para usuarios administradores.
- Panel de administración con información general.
- Gestión de publicaciones.
- Consulta y administración de contrataciones.

### Pagos
- Integración con Mercado Pago.
- Checkout para realizar pagos.
- Verificación del estado de las órdenes.
- Actualización del estado de pago de las contrataciones.
- Integración configurada para utilizar credenciales de prueba (Sandbox).

## Tecnologías utilizadas

- **PHP 8.3**
- **Laravel 13**
- **MySQL**
- **Blade**
- **HTML5**
- **CSS3**
- **Bootstrap**
- **JavaScript**
- **Mercado Pago API**

## Instalación y ejecución

Para ejecutar el proyecto localmente, es necesario tener instalado PHP, Composer, Node.js y MySQL.

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/GregoruttiMaxi24/TechFix.git
   ```

2. Ingresar a la carpeta del proyecto:

   ```bash
   cd TechFix
   ```

3. Instalar las dependencias de PHP:

   ```bash
   composer install
   ```

4. Instalar las dependencias de JavaScript:

   ```bash
   npm install
   ```

5. Crear el archivo de configuración:

   ```bash
   cp .env.example .env
   ```

   En Windows también se puede copiar manualmente `.env.example` y renombrarlo como `.env`.

6. Generar la clave de la aplicación:

   ```bash
   php artisan key:generate
   ```

7. Configurar en el archivo `.env` los datos de conexión a la base de datos MySQL.

8. Crear la base de datos y ejecutar las migraciones y los seeders:

   ```bash
   php artisan migrate --seed
   ```

9. Crear el enlace para acceder a los archivos públicos:

   ```bash
   php artisan storage:link
   ```

10. Compilar los recursos del frontend:

    ```bash
    npm run build
    ```

11. Iniciar el servidor de desarrollo:

    ```bash
    php artisan serve
    ```

La aplicación estará disponible en:

`http://127.0.0.1:8000`

## Configuración de Mercado Pago

Para utilizar la integración de pagos, se deben configurar las credenciales correspondientes en el archivo `.env`.

Se deben utilizar credenciales de prueba de Mercado Pago para realizar operaciones en el entorno Sandbox.

No se deben subir credenciales privadas ni archivos `.env` al repositorio.

## Integrantes

- Máximo Gregorutti
- Alan Ortiz

## Información académica

- **Institución:** Escuela Da Vinci
- **Materia:** Portales y Comercio Electrónico
- **Profesor:** Santiago Gallino
- **Proyecto:** TechFix
