# Contexto

El proyecto puede ejecutarse en modo local simple o con stack Docker Sail. La configuracion por defecto en .env.example usa SQLite, pero la infraestructura Docker provisiona MySQL y Redis.

## Requisitos

- PHP 8.3.
- Composer.
- Node.js y npm.
- Opcional: Docker para Sail.

## Setup recomendado

1. Instalar dependencias PHP.
2. Crear .env desde .env.example.
3. Generar APP_KEY.
4. Ejecutar migraciones.
5. Instalar dependencias frontend.
6. Compilar assets.

Atajo disponible en composer scripts:

- composer run setup

## Ejecucion en desarrollo

- composer run dev inicia servidor Laravel, worker de cola, logs con pail y vite en paralelo.
- npm run dev sirve frontend con Vite.

## Base de datos

- Entorno base: SQLite por default.
- Entorno Docker Sail: MySQL 8.4 + script de base de pruebas.
- Migrations incluyen tablas core (users, sessions, jobs, cache) y dominio (teams, projects, tasks, activities).

## Cache

- Cache por defecto: database (CACHE_STORE=database).
- Repositorio de proyectos implementa cache con tags y TTL configurable por config('saas.cache.projects_ttl').
- Riesgo: no se encontro config/saas.php, por lo que debe confirmarse origen de esa configuracion.

## Colas y jobs

- Cola por defecto: database.
- Script de desarrollo ejecuta queue:listen.
- Failed jobs configurado en database-uuids.

## Seeds de desarrollo

- DatabaseSeeder llama RolesAndPermissionsSeeder y, en local/staging, DevelopmentSeeder.
- DevelopmentSeeder crea usuario demo, equipo, proyectos activos, proyecto vencido y proyecto archivado.
- Riesgo: no se localizo RolesAndPermissionsSeeder en este recorrido.

## Observabilidad

- AppServiceProvider registra log de slow query cuando app local + debug true y tiempo > 1000 ms.
- Script de desarrollo usa laravel/pail para stream de logs.

## Operacion diaria sugerida

- Ejecutar test suite con composer run test.
- Revisar logs lentos en desarrollo para detectar cuellos de botella.
- Validar invalidez de cache tras operaciones de proyecto.
