# Clase 43-44 - Proyecto Laravel

Este repositorio contiene el proyecto desarrollado durante las clases 43 y 44 del curso de Desarrollo Web con Laravel.

## Estructura del Proyecto

El código principal de la aplicación se encuentra en el directorio `/proyect`.

## Características

- **Gestión de Personas**: CRUD completo para la entidad `Persona`.
- **Modelos**: Se han definido modelos para `Persona`, `Alumno`, `Humano` y `Figura`.
- **Migraciones**: Estructura de base de datos definida mediante migraciones para todas las entidades mencionadas.
- **Vistas**: Implementación de vistas utilizando Blade para el listado y creación de personas.

## Requisitos

- PHP ^8.2
- Composer
- Laravel ^11.31

## Instalación

1. Clona el repositorio.
2. Navega al directorio del proyecto:
   ```bash
   cd proyect
   ```
3. Instala las dependencias:
   ```bash
   composer install
   npm install
   ```
4. Configura el archivo `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Ejecuta las migraciones:
   ```bash
   php artisan migrate
   ```

## Uso

Para iniciar el servidor de desarrollo, ejecuta:
```bash
php artisan serve
```

Las rutas principales son:
- `/personas`: Listado de personas.
- `/crear_persona`: Formulario para agregar una nueva persona.
