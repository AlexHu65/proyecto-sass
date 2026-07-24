# Contexto

La base del proyecto combina convenciones Laravel con una capa de dominio dedicada para Projects y un patron Repository con decorador de cache.

## Vista de alto nivel

```mermaid
flowchart LR
    Cliente --> Web[Web Routes]
    Cliente --> API[API Routes]
    API --> Controller[ProjectController]
    Controller --> Service[ProjectService]
    Service --> RepoIntf[ProjectRepositoryInterface]
    RepoIntf --> CacheRepo[CachedProjectRepository]
    RepoIntf --> EloquentRepo[EloquentProjectRepository]
    EloquentRepo --> DB[(MySQL/SQLite)]
    Service --> Events[Domain Events]
    CacheRepo --> Redis[(Redis Cache)]
```

## Capas y responsabilidades

- Capa HTTP: rutas y controladores para exponer flujos web/API.
- Capa de dominio: DTOs, servicios y eventos que concentran reglas de negocio.
- Capa de infraestructura: repositorios Eloquent y decorador de cache.
- Capa de persistencia: modelos Eloquent y migraciones para estructura de datos.

## Patrones visibles

- Repository pattern mediante ProjectRepositoryInterface y su implementacion Eloquent.
- Decorator pattern con CachedProjectRepository para cache-aside.
- DTO pattern en CreateProjectDTO y UpdateProjectDTO para aislar payload de entrada.
- Domain events con ProjectCreated y ProjectArchived.
- Scoped queries y accessors/mutators avanzados en modelos Eloquent.

## Dependencias externas

- Base de datos: SQLite por defecto en .env.example, MySQL en compose.yaml.
- Cache y estructuras de tags: Redis disponible en compose.yaml y config/database.php.
- Cola: configuracion por defecto a database.
- Frontend build: Vite + TailwindCSS.

## Convenciones y decisiones

- Tipado estricto con declare(strict_types=1) en gran parte del codigo.
- SoftDeletes por defecto en BaseModel para entidades de negocio.
- UUID como route key en trait HasUuid.
- Reglas de integridad aplicadas en servicio de dominio y constraints SQL.

## Riesgos arquitectonicos detectados

- Desalineacion entre rutas activas y controlador de proyectos implementado.
- Dependencias referenciadas pero no localizadas (requests/resources/observers/traits auxiliares).
- Provider de Redis no aparece registrado en bootstrap/providers.php.
- Dependencia de config('saas.\*') sin archivo config/saas.php visible.
