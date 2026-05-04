# Club Manager API

API REST para la gestión de Clubes, Jugadores y Entrenadores construida con Symfony 8 (PHP 8.4), Doctrine ORM y SQLite.

---

## Requisitos previos

| Herramienta | Versión mínima |
|-------------|---------------|
| PHP | 8.2+ (probado en 8.4) |
| Composer | 2.x |
| Extensiones PHP | `pdo_sqlite`, `ctype`, `iconv` |
| Symfony CLI *(opcional)* | cualquier versión reciente |

---

## Instalación y puesta en marcha

### Opción A – Docker (recomendada, sin requisitos locales)

```bash
# Construir e iniciar (instala deps, migra BD y carga fixtures automáticamente)
docker compose up --build

# La API queda disponible en http://localhost:8000
```

Para ejecutar comandos dentro del contenedor:
```bash
docker compose exec app php bin/phpunit
docker compose exec app composer cs-check
```

### Opción B – Local

```bash
# 1. Instalar dependencias
composer install

# 2. Ejecutar migraciones
php bin/console doctrine:migrations:migrate --no-interaction

# 3. Cargar datos de ejemplo
php bin/console doctrine:fixtures:load --no-interaction

# 4. Arrancar servidor
symfony server:start
# o bien
php -S localhost:8000 -t public/
```

La API quedará disponible en `http://localhost:8000`.

---

## Endpoints disponibles

### Clubes

| Método | URL | Descripción |
|--------|-----|-------------|
| `POST` | `/clubs` | Crear un club nuevo |
| `PATCH` | `/clubs/{id}/budget` | Modificar presupuesto del club |
| `GET` | `/clubs/{id}/players` | Listar jugadores del club (filtro y paginación) |

**POST /clubs**
```json
// Request
{ "name": "Real Madrid CF", "budget": 500000000 }

// Response 201
{ "id": "uuid", "name": "Real Madrid CF", "budget": 500000000, "total_salaries": 0, "created_at": "...", "updated_at": "..." }
```

**PATCH /clubs/{id}/budget**
```json
// Request
{ "budget": 600000000 }
```

**GET /clubs/{id}/players?name=bell&page=1&pageSize=20**
```json
{
  "data": [{ "id": "uuid", "name": "Jude Bellingham", "salary": 15000000, "created_at": "..." }],
  "meta": { "total": 1, "page": 1, "page_size": 20, "total_pages": 1 }
}
```

### Jugadores

| Método | URL | Descripción |
|--------|-----|-------------|
| `POST` | `/players` | Crear jugador libre |
| `POST` | `/players/{id}/assign` | Asociar jugador a un club |
| `DELETE` | `/players/{id}/club` | Dar de baja jugador de su club |

**POST /players**
```json
{ "name": "Carlos López" }
```

**POST /players/{id}/assign**
```json
{ "club_id": "uuid-del-club", "salary": 1500000 }
```

### Entrenadores

| Método | URL | Descripción |
|--------|-----|-------------|
| `POST` | `/coaches` | Crear entrenador libre |
| `POST` | `/coaches/{id}/assign` | Asociar entrenador a un club |
| `DELETE` | `/coaches/{id}/club` | Dar de baja entrenador de su club |

### Errores

Todas las respuestas de error siguen la estructura:
```json
{
  "code": "BUSINESS_RULE_VIOLATION",
  "message": "Descripción del error",
  "details": { "campo": "valor" }
}
```

Códigos HTTP usados: `201` creado, `200` ok, `400` regla de negocio, `404` no encontrado, `422` validación.

---

## Ejecutar tests

```bash
# Todos los tests
composer test
# o: php bin/phpunit

# Solo tests unitarios
composer test-unit

# Solo tests funcionales
composer test-functional
```

---

## Calidad de código (Linter)

El proyecto usa **PHP CS Fixer** con el estándar `@Symfony` + reglas adicionales de calidad.

```bash
# Verificar sin modificar
composer cs-check

# Aplicar correcciones automáticamente
composer cs-fix
```

---

## Documentación de la API (OpenAPI)

El archivo `openapi.yaml` en la raíz contiene la especificación completa **OpenAPI 3.1**.

Para visualizarla:
- **Swagger UI online**: pega el contenido en [editor.swagger.io](https://editor.swagger.io)
- **Swagger UI local con Docker**:
  ```bash
  docker run -p 8080:8080 -e SWAGGER_JSON=/doc/openapi.yaml \
    -v $(pwd)/openapi.yaml:/doc/openapi.yaml swaggerapi/swagger-ui
  # Abre http://localhost:8080
  ```

---

## Arquitectura y decisiones técnicas

### Estructura de capas (`src/`)

```
src/
├── Domain/
│   ├── Entity/          # Club, Player, Coach (entidades Doctrine con lógica de dominio)
│   ├── Repository/      # Interfaces de repositorio (contratos)
│   └── Exception/       # BusinessRuleException (excepciones de dominio)
│
├── Application/
│   ├── Service/         # Casos de uso: CreateClubService, AssignPlayerToClubService, etc.
│   ├── DTO/             # Objetos de transferencia validados con symfony/validator
│   └── Notification/    # NotificationChannelInterface + NotificationDispatcher
│
├── Infrastructure/
│   ├── Persistence/     # Implementaciones Doctrine de los repositorios
│   ├── Notification/    # LogNotificationChannel (canal de log)
│   └── Http/
│       ├── Controller/  # ClubController, PlayerController, CoachController
│       ├── EventSubscriber/ # ExceptionSubscriber (manejo global de errores)
│       └── JsonRequestTrait.php
│
└── DataFixtures/        # AppFixtures (datos de ejemplo)
```

### Decisiones de diseño

**1. Arquitectura en tres capas (Domain / Application / Infrastructure)**  
Se separaron los contratos (interfaces) de las implementaciones concretas. Los servicios de aplicación solo dependen de interfaces de repositorio, no de Doctrine directamente. Esto permite testear la lógica de negocio sin base de datos mediante mocks.

**2. Reglas de negocio en entidades y servicios, no en controladores**  
- `Club::getTotalSalaries()` encapsula el cálculo de salarios.
- `Player::assignToClub()` gestiona la relación bidireccional en memoria.
- Los servicios (`AssignPlayerToClubService`, `ChangeClubBudgetService`) validan las reglas antes de persistir.

**3. SQLite como base de datos**  
Elegida por su simplicidad (sin servidor externo), idónea para un MVP y entorno de evaluación. La abstracción de Doctrine hace trivial el cambio a PostgreSQL/MySQL actualizando únicamente `DATABASE_URL`.

**4. Sistema de notificaciones extensible (Strategy + Composite)**  
- `NotificationChannelInterface` define el contrato para cualquier canal.
- `NotificationDispatcher` itera sobre todos los canales registrados con el tag `app.notification_channel`.
- Para añadir un nuevo canal (SMS, email, WhatsApp) basta implementar la interfaz; no requiere modificar código existente (principio Open/Closed).
- Implementación actual: `LogNotificationChannel` escribe en Monolog.

**5. UUID v4 como identificadores**  
Más adecuados para APIs REST que los IDs autoincrement: permiten generar el ID en el cliente, no revelan volumen de datos y funcionan bien en entornos distribuidos.

**6. Manejo centralizado de errores**  
`ExceptionSubscriber` captura `BusinessRuleException` → HTTP 400 e `InvalidArgumentException` → HTTP 404, garantizando respuestas JSON uniformes sin duplicar código en cada controlador.

**7. DTOs con Symfony Validator**  
La validación de formato/tipo se delega a los DTOs (`#[Assert\NotBlank]`, `#[Assert\Positive]`). Las reglas de negocio (límite salarial, exclusividad) se validan en los servicios. Separación de responsabilidades clara.

---

## Uso de IA (GitHub Copilot)

### Qué partes se generaron con IA

- **Scaffolding inicial**: la estructura de carpetas, los esqueletos de clases (entidades, repositorios, servicios, controladores) y los patrones de código repetitivo (DTOs, traits) fueron generados con IA como punto de partida.
- **Tests unitarios**: el esqueleto de los mocks y aserciones fue sugerido por IA.
- **OpenAPI spec**: el borrador inicial del `openapi.yaml` fue generado por IA y revisado manualmente para garantizar que los schemas y ejemplos coinciden con las respuestas reales.
- **Docker**: la configuración del `Dockerfile` y `docker-compose.yml` fue generada por IA.
- **README**: el borrador inicial fue generado por IA y revisado manualmente.

### Cómo se revisó y adaptó la salida

1. **Relaciones bidireccionales**: la IA generó las entidades sin gestionar la colección inversa en memoria. Se detectó el fallo en el test (`ChangeClubBudgetServiceTest::testThrowsWhenBudgetBelowCurrentSalaries`) y se corrigió añadiendo la gestión bidireccional en `Player::assignToClub()` y `Coach::assignToClub()`.

2. **Configuración de Doctrine**: la IA generó la configuración original con `identity_generation_preferences` de PostgreSQL, incompatible con SQLite. Se ajustó manualmente eliminando esa sección.

3. **Arquitectura de notificaciones**: la IA proponía un `EventDispatcher` de Symfony estándar. Se optó por un `NotificationDispatcher` propio con `#[TaggedIterator]` para mayor claridad y control, alineado con el patrón Strategy explicitado en los requisitos.

4. **Linter aplicado**: PHP CS Fixer detectó y corrigió inconsistencias de estilo en 33 archivos automáticamente tras la generación inicial.

5. **Verificación end-to-end**: se ejecutaron migraciones, fixtures y suite de tests completa (10/10) para validar que la solución generada funciona correctamente en el entorno real.

### Alineación con el objetivo del ejercicio

El uso de IA se limitó a acelerar el scaffolding y evitar código repetitivo, manteniendo en todo momento el control humano sobre las decisiones de arquitectura, las reglas de negocio y la calidad del código. La IA no decidió la estructura de capas ni los patrones de diseño: estos fueron definidos previamente y la IA los implementó.



