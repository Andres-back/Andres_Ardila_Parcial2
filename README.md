# Docker PHP + MySQL Demo

Aplicación web sencilla en PHP que expone un listado de usuarios y permite crear nuevos registros sobre una base de datos MySQL. El objetivo es construir y publicar una imagen personalizada en Docker Hub y luego orquestar la solución con Docker Compose.

## Requisitos

- Docker y Docker Compose
- Cuenta en Docker Hub (para publicar la imagen `php-app`)

## Estructura del proyecto

```
project-root/
├─ app/
│  ├─ Dockerfile
│  ├─ db.php
│  ├─ index.php
│  └─ users.php
├─ db/
│  └─ init.sql
├─ docker-compose.yml
├─ .env.example
└─ README.md
```

## Configuración inicial

1. Copia el archivo `.env.example` a `.env` y ajusta las credenciales si lo necesitas.
2. Asegúrate de haber iniciado sesión en Docker Hub (`docker login`).

## Construcción y publicación de la imagen PHP

Dentro de la carpeta `app/` se encuentra el `Dockerfile` que prepara la imagen basada en `php:8.2-apache` e instala las extensiones necesarias.

```bash
# Desde la raíz del proyecto
docker build -t andrecchh/php-app:1.0 ./app

docker push andrecchh/php-app:1.0
```

## Puesta en marcha con Docker Compose

Una vez que la imagen esté disponible en Docker Hub:

```bash
docker compose up -d
```

Esto levantará:

- **app**: contenedor basado en la imagen `andrecchh/php-app:1.0` sirviendo PHP en `http://localhost:8080`
- **db**: contenedor MySQL 8 con datos persistentes en el volumen `db_data`

La base de datos se inicializa con `db/init.sql`, creando la tabla `users` e insertando tres registros de ejemplo.

## Endpoints

- `GET /users`: devuelve todos los usuarios en formato JSON.
- `POST /users`: recibe `{ "name": "Nombre", "email": "correo@example.com" }` y crea un nuevo usuario.

También se incluye una página HTML simple en `index.php` para listar y crear usuarios desde el navegador.

## Limpieza

```bash
docker compose down
```

Si necesitas liberar el volumen persistente:

```bash
docker compose down -v
```

## Próximos pasos

- Subir el proyecto a GitHub con el nombre `docker-php-mysql` según los lineamientos del parcial.
