# Sistema de Gestión Integral – Panadería Emanuel

**Proyecto académico – 2026**

## 1. Descripción del proyecto

Sistema web desarrollado para gestionar los principales procesos de la Panadería Emanuel, ubicada en Cusco, Perú.

El sistema permite organizar la información de clientes, productos, inventario, producción, pedidos, ventas y otras operaciones del negocio.

## 2. Objetivo

Desarrollar un sistema web que permita mejorar el control de las operaciones de la panadería, mantener organizada la información y facilitar el seguimiento de sus procesos.

## 3. Tecnologías utilizadas

- PHP 8.3
- Laravel 13
- PostgreSQL 17
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Git y GitHub

## 4. Módulos del sistema

- Panel principal
- Inicio de sesión y seguridad
- Usuarios, roles y permisos
- Clientes y direcciones
- Productos y categorías
- Inventario de insumos
- Movimientos de inventario
- Inventario de productos terminados
- Recetas y producción
- Pedidos y ventas
- Pagos
- Compras y proveedores
- Caja
- Distribución y entregas
- Reportes
- Auditoría

## 5. Instalación del proyecto

### Requisitos

- PHP 8.3 o superior
- Composer
- PostgreSQL
- Node.js y npm

### Pasos

1. Clonar el repositorio:

   `git clone https://github.com/GER-man21/panaderia-emanuel.git`

2. Ingresar a la carpeta:

   `cd panaderia-emanuel`

3. Instalar dependencias:

   `composer install`

4. Crear el archivo de configuración:

   `copy .env.example .env`

5. Generar la clave:

   `php artisan key:generate`

6. Configurar la conexión a PostgreSQL en `.env`.

7. Ejecutar las migraciones y datos iniciales:

   `php artisan migrate --seed`

8. Instalar dependencias frontend:

   `npm install`

9. Compilar recursos:

   `npm run build`

10. Iniciar Laravel:

    `php artisan serve`

## 6. Evidencias del sistema

Las capturas de pantalla del proyecto se encuentran en la carpeta `docs/capturas`.

## 7. Autor

**Germán Chillihuani Gonzalo**

Programa de Estudios: Desarrollo de Sistemas de Información.

Instituto de Educación Superior Túpac Amaru – Cusco, Perú.

**Año: 2026**