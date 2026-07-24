# Contexto

El dominio mejor definido del repositorio es la gestion de proyectos. Las reglas principales residen en ProjectService, apoyadas por enums, DTOs y excepciones de negocio.

## Entidades principales

- Team: contexto organizacional y plan del cliente.
- Project: unidad de trabajo principal con estado, owner y fecha objetivo.
- Task: trabajo granular dentro de un proyecto, con prioridad y estado.
- Activity: bitacora de eventos de negocio sobre entidades polimorficas.
- User: actor autenticado, owner de equipos/proyectos y potencial assignee.

## Reglas de negocio observables

- Limite de proyectos por plan de team antes de crear.
- Slug unico por equipo para evitar colisiones de URL.
- Proyecto archivado no puede editarse.
- Solo proyectos archivados pueden eliminarse.
- Archivado de proyecto dispara evento de dominio.

## Enums del dominio

- ProjectStatus: active, archived, on_hold.
- TaskStatus: pending, in_progress, completed, on_hold.
- TaskPriority: low, medium, high.

## Comportamientos de dominio relevantes

- Scopes de Project para filtrar por equipo, owner, estado y vencimiento.
- Accesor progress_percentage calculado por conteo de tareas.
- Accesor is_overdue para detectar vencimiento operativo.
- Task soporta jerarquia padre-hija para subtareas.
- Activity implementa relacion morphTo hacia el subject auditado.

## Excepciones del dominio

- PlanLimitReachedException para limite de plan.
- ProjectNotEditableException para restricciones de estado.

## Huecos funcionales a validar

- Se referencian ProjectObserver, HasAuditLog, ProjectMember y Tag sin archivo observable.
- Se referencian request/resource de API de proyectos que no aparecen en el arbol actual.
- Team usa factory en seeders, pero no se observa TeamFactory en database/factories.
