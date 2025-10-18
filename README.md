# Sistema de Gestión de Averías con WebSocket

Sistema en tiempo real para registrar y gestionar averías técnicas con notificaciones WebSocket.

## Características

- **Registro en tiempo real** - WebSocket para actualizaciones instantáneas
- **Gestión completa** - Averías pendientes y solucionadas
- **Interfaz moderna** - Bootstrap 5 con diseño responsive
- **APIs JSON** - Endpoints para integración
- **Validaciones** - Frontend y backend
- **Logs en terminal** - Monitoreo en tiempo real

## Requisitos

- PHP 8.0+
- Composer
- Servidor web (Apache/Nginx)
- Base de datos MySQL/MariaDB

## Instalación

### 1. Instalar dependencias
```bash
composer install
```

### 2. Configurar base de datos
```bash
php spark migrate
php spark db:seed AveriasSeeder
```

### 3. Iniciar servidor WebSocket
```bash
php server.php
```

## Uso

### URLs principales:
- **Averías Pendientes**: `http://averia-socket.test/averias`
- **Averías Solucionadas**: `http://averia-socket.test/averias/solucionadas`
- **Registrar Avería**: `http://averia-socket.test/averias/registrar`

### APIs JSON:
- `POST /public/api/averias/registrar` - Crear avería
- `GET /public/api/averias/listar` - Listar pendientes
- `GET /public/api/averias/solucionadas` - Listar solucionadas
- `PUT /public/api/averias/atender/{id}` - Marcar como solucionada

## Funcionalidades

1. **Registrar averías** con validación en tiempo real
2. **Ver listas** de pendientes y solucionadas
3. **Marcar como atendidas** con un clic
4. **Actualizaciones automáticas** vía WebSocket
5. **Logs JSON** en terminal del servidor

## Tecnologías

- **Backend**: CodeIgniter 4
- **WebSocket**: Ratchet/ReactPHP
- **Frontend**: Bootstrap 5 + JavaScript
- **Base de datos**: MySQL
- **APIs**: JSON REST