# Cooperativa de Agua

Aplicacion desarrollada con Laravel 12 para gestionar medidores, lecturas y alertas de consumo.

## Ejecutar el proyecto con Docker

Docker permite ejecutar PHP, Apache y MySQL sin depender de una instalacion local de XAMPP.

### Requisitos

- Docker Desktop instalado y en ejecucion.
- Docker Compose, que ya viene incluido en las versiones actuales de Docker Desktop.

### Inicio rapido

Desde la carpeta del proyecto, ejecutar:

```powershell
docker compose up -d --build
```

El primer comando construye la imagen y levanta los servicios. En inicios posteriores puedes usar `docker compose up -d`.

El archivo `compose.yaml` crea dos servicios:

- `app`: Laravel con PHP y Apache.
- `database`: MySQL 8.4.

Al iniciar, el contenedor espera a MySQL, genera la clave de Laravel si es necesario y ejecuta:

```powershell
php artisan migrate --seed --force
```

Abrir:

- Aplicacion: http://localhost:8000
- MySQL desde el host: `127.0.0.1:3307`

### Detener los servicios de Docker Compose

```powershell
docker compose down
```

### Configuracion opcional

Puede crear un archivo `.env` en la raiz del proyecto para cambiar los puertos publicados. Ejemplo:

```dotenv
APP_PORT=8000
DB_PORT_HOST=3307
```

Los valores mostrados son los predeterminados. La base de datos usa credenciales de desarrollo definidas en `compose.yaml`.

> No agregue al repositorio contrasenas reales ni el archivo `.env` local.

### Comandos utiles

Detener los contenedores conservando la base de datos:

```powershell
docker compose down
```

Volver a construir despues de cambiar `Dockerfile`, Composer o dependencias:

```powershell
docker compose up -d --build
```

Ver los contenedores:

```powershell
docker compose ps
```

Ver los registros:

```powershell
docker compose logs -f app
docker compose logs -f database
```

Ejecutar Artisan dentro del contenedor:

```powershell
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan test
```

Entrar al contenedor de la aplicacion:

```powershell
docker compose exec app bash
```

Entrar a MySQL:

```powershell
docker compose exec database mysql -ucooperativa -pcooperativa cooperativa_agua
```

### Eliminar tambien los datos

Este comando elimina los contenedores y los volumenes con la base de datos y el almacenamiento persistente:

```powershell
docker compose down -v
```

## Archivos Docker

- `Dockerfile`: construye la imagen de PHP 8.2, Apache, Composer y los archivos compilados por Vite.
- `compose.yaml`: archivo YAML que configura los servicios de Laravel y MySQL.
- `.dockerignore`: evita copiar archivos innecesarios o sensibles dentro de la imagen.
- `docker/entrypoint.sh`: prepara Laravel y ejecuta las migraciones al iniciar.
- `docker/apache/vhost.conf`: configura Apache para usar el directorio publico de Laravel.
