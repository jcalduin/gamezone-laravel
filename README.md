# GameZone

Catalogo de videojuegos desarrollado con Laravel para practicar fundamentos de backend y arquitectura MVC.

## Descripcion

GameZone es una aplicacion CRUD basica orientada al aprendizaje. Permite listar videojuegos, crear nuevos registros y eliminarlos de forma segura mediante soft deletes.

Este proyecto forma parte de una serie personal para documentar progreso y consolidar buenas practicas con Laravel.

## Funcionalidades actuales

- Listado de videojuegos.
- Formulario de alta con validaciones del lado del servidor.
- Eliminacion logica con `SoftDeletes` (no borra fisicamente el registro).
- Datos iniciales mediante seeder.
- Vistas con Blade.

## Stack tecnologico

- PHP 8.3
- Laravel 11
- MySQL (entorno Laragon)
- Blade
- Vite

## Requisitos

- PHP 8.3+
- Composer
- Node.js y npm
- MySQL

## Instalacion y ejecucion local

1. Clonar el repositorio:

```bash
git clone https://github.com/TU_USUARIO/TU_REPOSITORIO.git
cd gamezone
```

2. Instalar dependencias de backend y frontend:

```bash
composer install
npm install
```

3. Configurar entorno:

```bash
cp .env.example .env
php artisan key:generate
```

En PowerShell puedes usar:

```powershell
copy .env.example .env
php artisan key:generate
```

4. Configurar credenciales de base de datos en `.env` y ejecutar migraciones con datos de prueba:

```bash
php artisan migrate --seed
```

5. Iniciar el proyecto:

```bash
php artisan serve
npm run dev
```

Aplicacion disponible en `http://127.0.0.1:8000`.

## Rutas principales

- `GET /` listado de videojuegos.
- `GET /crear` formulario de alta.
- `POST /guardar` guardar videojuego.
- `DELETE /eliminar/{id}` eliminacion logica.

## Aprendizajes aplicados

- Arquitectura MVC.
- Migraciones y versionado de esquema.
- Eloquent ORM.
- Validacion de formularios en controlador.
- Proteccion CSRF y spoofing de metodos HTTP.
- Soft deletes.

## Estado del proyecto

Proyecto funcional para fines educativos. Enfocado en fundamentos de Laravel y buenas practicas base.

## Autor

Desarrollado por jcalduin como parte de la ruta de aprendizaje en Laravel.