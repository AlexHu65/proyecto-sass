# Contexto

La persistencia combina tablas base de Laravel con tablas de dominio para equipos, proyectos, tareas y actividades. Predomina soft delete y uso de UUID en entidades del dominio.

## Tabla users

- PK: id.
- Campos clave: name, email unique, password, email_verified_at.
- Uso: autenticacion y ownership.

## Tabla teams

- PK: id.
- Campos clave: uuid unique, owner_id FK users, name, slug unique, plan.
- Integridad: cascadeOnDelete sobre owner.
- Observacion: softDeletes habilitado.

## Tabla projects

- PK: id.
- Campos clave: uuid unique, team_id FK, owner_id FK users, slug, status, due_date.
- Restriccion clave: unique compuesto (team_id, slug).
- Indices operativos: (team_id,status), (team_id,due_date), (owner_id,status).
- Observacion: softDeletes habilitado.

## Tabla tasks

- PK: id.
- Campos clave: uuid unique, project_id FK, parent_id self FK nullable, assignee_id FK users nullable, status, priority, position.
- Indices operativos: (project_id,status), (project_id,position), (assignee_id,status).
- Observacion: softDeletes habilitado.

## Tabla activities

- PK: id.
- Campos clave: uuid unique, team_id FK, causer_id FK users nullable, subject_type, subject_id, event, properties json.
- Indices operativos: (subject_type,subject_id), (team_id,created_at).
- Observacion: no softDeletes para preservar inmutabilidad del log.

## Relaciones de negocio

- Team 1:N Project.
- Project 1:N Task.
- Task 1:N Task (subtasks).
- User 1:N Project (owner).
- User 1:N Task (assignee, nullable).
- Activity N:1 polymorphic hacia subject.

## Casts y tipos aplicados

- Project.status y Task.status/priority casteados a enums.
- due_date y completed_at en formato immutable date/datetime.
- Activity.properties casteado a array.

## Riesgos de integridad

- Faltan evidencias de constraints de dominio fuera de proyectos (ej. limites para tareas por plan).
- No se observa migration para tablas pivote/referenciadas por Task.tags (task_tags, tags).
- No se observan tablas para ProjectMember, aunque existe relacion en modelo Project.
