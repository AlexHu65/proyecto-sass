# Contexto

El estado actual muestra endpoints API minimos activos y una implementacion de controlador de proyectos que aun no aparece conectada en rutas.

## Endpoints activos observables

- GET / -> responde {"message":"API is working"}.
- GET /health -> responde {"status":"ok"}.
- GET / (web) -> renderiza vista welcome.

## Endpoints potenciales (controlador implementado)

ProjectController incluye metodos para:

- index
- store
- show
- update
- archive
- destroy

Estos metodos sugieren un CRUD de proyectos con accion de archivado, pero no se observan rutas que los publiquen al cliente.

## Contratos esperados por el controlador

- StoreProjectRequest para validacion de creacion.
- UpdateProjectRequest para validacion de actualizacion.
- ProjectResource para serializacion de salida.

No se localizaron esos archivos en el arbol actual, por lo que no es posible documentar reglas de validacion HTTP finales.

## Seguridad y autorizacion

- El controlador usa auth()->user() y auth()->id(), por lo que espera usuario autenticado.
- No se observan policies o middleware de autorizacion asociados a Project en rutas activas.

## Errores y respuestas de negocio esperables

- PlanLimitReachedException al exceder cupo de proyectos por plan.
- ProjectNotEditableException al editar o eliminar en estado no permitido.
- HTTP 201 en creacion y 204 en eliminacion, segun controlador.

## Recomendaciones de cierre API

- Registrar rutas versionadas para el controlador de proyectos.
- Implementar request classes y API resources faltantes.
- Definir contrato de errores consistente para excepciones de dominio.
