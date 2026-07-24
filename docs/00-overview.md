# Contexto

Este repositorio implementa una aplicacion SaaS de gestion de proyectos y tareas sobre Laravel 13 y PHP 8.3. El codigo muestra una arquitectura orientada a dominio para el modulo de proyectos, con repositorios, DTOs, eventos y reglas de negocio explicitas.

## Proposito

El sistema busca permitir que equipos organicen su trabajo en proyectos y tareas con estados, prioridades, fechas objetivo y trazabilidad basica de actividad.

## Alcance funcional

Incluye:

- Modelo multi-equipo con entidades Team, Project, Task y Activity.
- Reglas de negocio para crear, actualizar, archivar y eliminar proyectos.
- Soporte de cache para consultas de proyectos por equipo.
- Estructura para eventos de dominio relacionados con proyectos.

No incluye, al estado actual observable:

- Endpoints CRUD de proyectos expuestos en rutas API activas.
- Modulos de autenticacion de equipos completamente visibles en este repo.
- Cobertura de pruebas funcionales del dominio de proyectos.

## Capacidades clave

- Gestion de proyectos con estado y fecha limite.
- Gestion de tareas con prioridad, subtareas y asignacion.
- Registro de actividades polimorficas asociadas a entidades.
- Preparacion para ejecucion local con scripts de desarrollo y Docker Sail.

## Supuestos y limites

- El dominio principal activo es Projects; otros modulos aparecen parciales.
- Existen referencias a clases no presentes en el arbol actual, por lo que parte del flujo no puede validarse de extremo a extremo.
- El README actual es el default de Laravel y no documenta el producto.
