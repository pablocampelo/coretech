# CoreTech

E-commerce de componentes informáticos y periféricos desarrollado con Laravel.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)

## Descripción

CoreTech es una aplicación web de comercio electrónico desarrollada como proyecto académico para la asignatura Desarrollo Web en Entorno Servidor (DWES).

## Funcionalidades

- Registro y autenticación de usuarios.
- Control de acceso mediante roles.
- Catálogo dinámico de productos.
- Búsqueda, filtrado, ordenación y paginación.
- Carrito de compra mediante sesiones.
- Gestión de pedidos y existencias.
- Historial individual de compras.
- Panel de administración.
- CRUD de productos y categorías.
- Consulta administrativa de usuarios y pedidos.

## Tecnologías

- Laravel 13
- PHP 8.5
- MySQL
- Eloquent ORM
- Blade
- Bootstrap 5
- JavaScript
- Vite

## Arquitectura

La aplicación sigue el patrón MVC (Modelo-Vista-Controlador) y utiliza una base de datos relacional gestionada mediante migraciones y modelos Eloquent.

## Instalación

1. Clonar el repositorio.
2. Ejecutar `composer install`.
3. Ejecutar `npm install`.
4. Crear el archivo `.env` a partir de `.env.example`.
5. Configurar la conexión a MySQL y crear la base de datos.
6. Ejecutar `php artisan key:generate`.
7. Ejecutar `php artisan migrate`.
8. Ejecutar `php artisan db:seed` para cargar los datos de desarrollo.
9. Ejecutar `npm run build`.
10. Ejecutar `php artisan serve`.

## Seguridad

- Middleware de autenticación y autorización.
- Protección CSRF.
- Hashing de contraseñas.
- Validación de peticiones.
- Consultas parametrizadas mediante Eloquent.
- Transacciones de base de datos.

## Estado del proyecto

Desarrollo funcional completado. Pendiente de verificación integral y despliegue.

Proyecto académico sin procesamiento de pagos reales.

## Autor

Pablo

Desarrollo Web en Entorno Servidor — 2026.

**CoreTech — Power your performance.**
