# 🔄 Plan de Rollback - Migración PHP 8.4

## 🎯 Objetivo

Documentar los pasos para revertir la migración a PHP 8.4 en caso de problemas críticos en producción.

## 📋 Escenarios de Rollback

### 1. Errores de Compatibilidad Críticos

**Síntomas:**
- Errores fatales al cargar plugins
- Errores en la interfaz de administración
- Errores en la visualización frontend
- Errores en integraciones externas

**Rollback:**
```bash
# 1. Revertir a PHP 7.4 (o versión anterior)
docker-compose pull wordpress:php7.4
docker-compose build --no-cache
docker-compose up -d

# 2. Verificar funcionamiento
curl -s http://localhost:8080/

# 3. Si persisten errores:
docker exec wordpress wp plugin deactivate --all --skip-plugins=mu-plugins --allow-root
docker exec wordpress wp theme switch twentyseventeen --allow-root
```

### 2. Errores de Rendimiento

**Síntomas:**
- Tiempos de respuesta > 3s
- Alta utilización de memoria (> 80%)
- Errores de OOM (Out Of Memory)
- Caches fallidas

**Rollback:**
```bash
# 1. Reducir carga
docker exec wordpress wp option delete autoload --allow-root

# 2. Desactivar plugins no esenciales
docker exec wordpress wp plugin deactivate some-plugin --allow-root

# 3. Si persiste: revertir a PHP 7.4
docker-compose pull wordpress:php7.4
docker-compose build --no-cache
docker-compose up -d
```

### 3. Errores de Base de Datos

**Síntomas:**
- Errores de conexión
- Errores de codificación
- Errores de transacciones
- Bloqueos de tablas

**Rollback:**
```bash
# 1. Revertir a PHP 7.4 (PHP 7.4 tiene diferentes comportamientos)
docker-compose pull wordpress:php7.4
docker-compose build --no-cache
docker-compose up -d

# 2. Si es problema de datos:
docker exec wordpress wp db repair --allow-root
docker exec wordpress wp db check --allow-root
```

### 4. Errores de Integración Externa

**Síntomas:**
- API externas fallando
- Webhooks no entregando
- Emails no enviándose
- Pagos fallando

**Rollback:**
```bash
# 1. Mantener PHP 8.4 pero desactivar plugin problemático
docker exec wordpress wp plugin deactivate some-plugin --allow-root

# 2. Si no hay plugins: revertir a PHP 7.4
docker-compose pull wordpress:php7.4
docker-compose build --no-cache
docker-compose up -d
```

## 📋 Procedimiento Completo

### Paso 1: Backup Completo

```bash
# Backup de archivos
tar -czf backup_$(date +%Y%m%d_%H%M%S).tar.gz wordpress

# Backup de base de datos
docker exec wordpress wp db export backup_$(date +%Y%m%d_%H%M%S).sql --allow-root

# Backup de opciones
docker exec wordpress wp export options_backup_$(date +%Y%m%d_%H%M%S).json --allow-root
```

### Paso 2: Reversión Rápida

```bash
# Parar contenedores actuales
docker-compose down

# Revertir imagen de PHP
docker-compose pull wordpress:php7.4

# Reconstruir y reiniciar
docker-compose build --no-cache
docker-compose up -d

# Verificar
curl -s http://localhost:8080/
```

### Paso 3: Verificación

```bash
# 1. Verificar carga del núcleo
docker exec wordpress php -r "require 'wp-load.php'; echo 'WP: '$wp_version.PHP_EOL;"

# 2. Verificar plugins
docker exec wordpress php -r "require 'wp-load.php'; print_r(get_site_option('active_sitewide_plugins'));"

# 3. Verificar errores
docker exec wordpress tail -100 wp-content/debug.log 2>/dev/null || echo "No debug log"
```

### Paso 4: Restauración de Datos (si es necesario)

```bash
# 1. Restaurar base de datos
docker exec wordpress wp db import backup_$(date +%Y%m%d_%H%M%S).sql --allow-root

# 2. Restaurar opciones
docker exec wordpress wp import options_backup_$(date +%Y%m%d_%H%M%S).json --allow-root

# 3. Reconstruir caches
docker exec wordpress wp cache flush --allow-root
```

## 📊 Métricas para Decidir Rollback

| Métrica | Umbral | Acción |
|---------|--------|--------|
| Errores fatales | > 0 | Rollback inmediato |
| Errores de compatibilidad | > 5/hora | Rollback |
| Tiempos de respuesta | > 3s (promedio) | Optimizar o rollback |
| Utilización de memoria | > 85% | Optimizar o rollback |
| Disponibilidad | < 95% | Rollback |

## 🎯 Decisiones de Rollback

### Decisión 1: ¿Rollback completo o parcial?

| Escenario | Acción |
|-----------|--------|
| Errores fatales | Rollback completo a PHP 7.4 |
| Errores de rendimiento | Optimizar primero, luego rollback |
| Errores de integración | Desactivar plugins primero, luego rollback |

### Decisión 2: ¿Revertir a PHP 7.4 o mantener PHP 8.4?

| Factor | PHP 7.4 | PHP 8.4 |
|--------|---------|---------|
| Compatibilidad | ✅ | ✅ |
| Rendimiento | ⚠️ Ligeramente menor | ✅ |
| Características | ⚠️ Sin nuevas | ✅ |
| Estabilidad | ✅ | ✅ |

## 📋 Checklist Post-Rollback

- [ ] Verificar carga del núcleo WordPress
- [ ] Verificar todos los plugins
- [ ] Verificar temas
- [ ] Verificar integraciones externas
- [ ] Verificar rendimiento
- [ ] Verificar errores
- [ ] Documentar problema encontrado
- [ ] Planificar mejoras

## 🎯 Mejoras Post-Rollback

Si se decide mantener PHP 8.4 después del rollback, considerar:

1. **Actualizar plugins** a versiones más recientes
2. **Actualizar tema** a versión más reciente
3. **Revisar código** personalizado
4. **Ajustar configuración** de PHP
5. **Incrementar recursos** (memoria, CPU)

## 📊 Registro de Rollbacks

```
# Formato: [Fecha] [Causa] [Acción] [Resultado]
[2026-12-01] Errores de compatibilidad en plugins | Revertido a PHP 7.4 | ✅ Funcional
[2026-12-02] Errores de rendimiento | Optimizado | ✅ Mejorado
```

---
*Generado el 01 Dic 2026 para la migración a PHP 8.4*
