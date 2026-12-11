# Logística Integral Perú

Aplicación web para consultar el estado de los envíos registrados a nivel nacional. Muestra el detalle de cada envío y un resumen de los envíos entregados, en tránsito y pendientes. Docker Compose ejecuta la aplicación con PHP y Apache y la conecta a MySQL.

## Requisitos

- Docker Desktop instalado y en ejecución.
- Git instalado.

## Configuración y ejecución

Desde la raíz del repositorio, copia `.env.example` a `.env`. En PowerShell, ejecuta:

```powershell
Copy-Item .env.example .env
```

Si ya tienes un archivo `.env`, conserva tu configuración. En ese archivo puedes ajustar los puertos y las credenciales de MySQL.

Construye la imagen de la aplicación e inicia los servicios en segundo plano:

```powershell
docker compose up -d --build
```

Con la configuración predeterminada, accede a los servicios en estas direcciones:

- **Aplicación web** en [http://localhost:8090](http://localhost:8090).
- **MySQL** en `localhost:3308`. Usa el nombre de la base de datos, el usuario y la contraseña definidos en `MYSQL_DATABASE`, `MYSQL_USER` y `MYSQL_PASSWORD` en `.env`.

## Comandos de administración

| Comando | Acción |
| --- | --- |
| `docker compose ps` | Muestra el estado de los servicios. |
| `docker compose logs -f` | Sigue los registros de ambos servicios. Añade `web` o `mysql` para consultar un solo servicio. |
| `docker compose exec web sh` | Abre una consola dentro del contenedor web. |
| `docker compose down` | Detiene y elimina los contenedores y la red del proyecto. |
| `docker compose down -v` | Detiene los servicios y elimina también el volumen de MySQL y sus datos. |

## Persistencia de datos

MySQL guarda sus datos en el volumen `logistica-data`. Los datos se conservan al ejecutar `docker compose down` y volver a iniciar los servicios. MySQL ejecuta `database/init.sql` cuando inicializa un volumen vacío. Si ejecutas `docker compose down -v`, se pierden los datos almacenados y el siguiente arranque vuelve a cargar los datos iniciales.
