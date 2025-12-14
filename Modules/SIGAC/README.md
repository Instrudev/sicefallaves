# SIGAC - Dispensador de llaves

API REST para controlar el dispensador físico de llaves. Permite autenticar instructores por huella biométrica, validar programación activa, seleccionar la llave disponible, ubicar el slot físico y registrar auditoría de movimientos.

## Requisitos
- PHP 8.x
- Laravel 8
- nwidart/laravel-modules
- Base de datos con las tablas `people`, `instructor_program_people`, `instructor_programs`, `environment_instructor_program`, `environment_keys`, `keys`, `wheel_slots` y `key_movements`.
- Autenticación con tokens Bearer usando Sanctum.

## Configuración `.env`
Asegúrate de tener configuradas las variables de base de datos y Sanctum:

```
SANCTUM_STATEFUL_DOMAINS=localhost
SESSION_DRIVER=cookie
SESSION_DOMAIN=localhost
```

## Generación del token
Crea un token de dispositivo para el cliente Python (usuario con permisos en Sanctum):

```
php artisan tinker
>>> $user = \App\Models\User::where('email', 'dispositivo@example.com')->first();
>>> $token = $user->createToken('dispensador');
>>> $token->plainTextToken;
```

Usa el valor generado como Bearer Token en todas las peticiones al prefijo `/api/sigac`.

## Endpoints

### 1. Autenticación biométrica y dispensado
`POST /api/sigac/biometric/auth`

Request:
```json
{
  "biometric_code": "STRING"
}
```

Respuestas:
- Autorizado (`200`): devuelve persona, programación, ambiente, llave, slot y comando de giro.
- No autorizado (`403`): `{ "authorized": false, "reason": "NO_ACTIVE_SCHEDULE" }` (u otro motivo).

### 2. Confirmación del dispensado
`POST /api/sigac/dispense/confirm`

Request:
```json
{
  "key_id": 22,
  "slot_id": 14
}
```

Respuestas:
- Confirmado (`200`): `{ "confirmed": true, "slot": { ... } }`
- Conflicto (`409`): `{ "confirmed": false, "reason": "SLOT_KEY_MISMATCH" }`

### 3. Devolución de llave
`POST /api/sigac/keys/return`

Request:
```json
{
  "biometric_code": "STRING",
  "key_id": 22,
  "slot_id": 14
}
```

Respuestas:
- Devuelto (`200`): incluye comando `RETURN` con `rotate_to` del slot.
- Conflicto (`409`): `{ "returned": false, "reason": "PERSON_NOT_FOUND" }` u otra causa.

## Flujo completo
1. Python envía `biometric_code` a `/api/sigac/biometric/auth`.
2. Laravel identifica a la persona, valida programación activa, selecciona ambiente y llave `AVAILABLE`, bloquea slot `READY`, registra `key_movements` con acción `DISPENSE` y devuelve el ángulo para el motor.
3. Python confirma el dispensado en `/api/sigac/dispense/confirm` para bloquear el slot como `BUSY`.
4. Al retornar la llave, Python envía a `/api/sigac/keys/return` el código biométrico, llave y slot. El sistema marca la llave `AVAILABLE`, el slot `READY`, registra `key_movements` acción `RETURN` y devuelve el ángulo del slot.

## Ejemplo en Python
```python
import requests

TOKEN = "<bearer_token>"
BASE_URL = "http://localhost/api/sigac"
HEADERS = {"Authorization": f"Bearer {TOKEN}"}

# 1. Solicitar dispensado
resp = requests.post(
    f"{BASE_URL}/biometric/auth",
    json={"biometric_code": "ABC123"},
    headers=HEADERS,
    timeout=10,
)
resp.raise_for_status()
data = resp.json()

if not data.get("authorized"):
    raise SystemExit(f"No autorizado: {data.get('reason')}")

slot_angle = data["slot"]["angle_deg"]
# Enviar comando al Arduino con data["command"]

# 2. Confirmar dispensado
confirm = requests.post(
    f"{BASE_URL}/dispense/confirm",
    json={"key_id": data["key"]["id"], "slot_id": data["slot"]["id"]},
    headers=HEADERS,
    timeout=10,
)
confirm.raise_for_status()

# 3. Retornar la llave
returned = requests.post(
    f"{BASE_URL}/keys/return",
    json={
        "biometric_code": "ABC123",
        "key_id": data["key"]["id"],
        "slot_id": data["slot"]["id"],
    },
    headers=HEADERS,
    timeout=10,
)
returned.raise_for_status()
```

## Manejo de errores
- `authorized/confirmed/returned = false` incluye campo `reason` con el motivo (ej. `PERSON_NOT_FOUND`, `NO_SLOT_READY`, `SLOT_KEY_MISMATCH`).
- Errores de validación devuelven `422` con los campos inválidos.

## Seguridad
- Todas las rutas del módulo usan middleware `auth:sanctum` y requieren Bearer Token válido.
- Operaciones críticas se ejecutan en transacciones con `lockForUpdate` para evitar condiciones de carrera al asignar llaves y slots.
