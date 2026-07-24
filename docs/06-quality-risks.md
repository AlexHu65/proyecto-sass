# Contexto

La base muestra buen avance de arquitectura en dominio de proyectos, pero con brechas de ensamblado en capa HTTP y algunas referencias no resueltas que incrementan riesgo de integracion.

## Estado de calidad actual

- Tipado estricto aplicado en buena parte del codigo.
- Separacion clara por capas en el modulo Projects.
- Migrations con indices utiles para consultas frecuentes.
- Tests existentes son solo ejemplos base (Feature/Unit), sin cobertura de dominio.

## Riesgos tecnicos

1. Rutas API de proyectos no publicadas.
   Impacto: funcionalidad de negocio no accesible externamente.

2. Clases referenciadas no localizadas (requests/resources/observer/traits/modelos relacionados).
   Impacto: errores de autoload o ejecucion en runtime.

3. Dependencia config('saas.\*') sin archivo config/saas.php visible.
   Impacto: valores null o defaults no previstos en reglas de negocio/cache.

4. RedisServiceProvider no registrado en bootstrap/providers.php.
   Impacto: inicializacion de optimizaciones de Redis no garantizada.

5. Import de namespace inconsistente en RepositoryServiceProvider para ProjectService.
   Impacto: contextual binding potencialmente inefectivo.

6. Cobertura de pruebas insuficiente en casos criticos de dominio.
   Impacto: regresiones no detectadas en reglas de limite, archivado y borrado.

## Prioridad de mitigacion (30-90 dias)

## 0-30 dias

- Publicar rutas versionadas para ProjectController.
- Crear/validar StoreProjectRequest, UpdateProjectRequest y ProjectResource.
- Incorporar config/saas.php con planes y TTLs.
- Corregir binding de ProjectService en RepositoryServiceProvider.

## 31-60 dias

- Completar clases de dominio referenciadas (Observer, traits, modelos pivote/tags).
- Registrar y validar RedisServiceProvider si el entorno lo requiere.
- Agregar pruebas de integracion para CRUD + reglas de negocio.

## 61-90 dias

- Medir rendimiento de consultas con dataset real.
- Definir contrato de errores de dominio para API publica.
- Endurecer pipeline CI con lint + test + analisis estatico.

## Indicadores sugeridos

- Cobertura de tests de dominio de proyectos.
- Tasa de errores 5xx en endpoints de proyectos.
- Latencia p95 de listados por equipo.
- Porcentaje de cache hit para consultas de proyectos.
