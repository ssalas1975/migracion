# 🏭 Preparación para Producción - PHP 8.4

## 📋 Cambios Realizados

### 1. Hard-coded `DOMAIN_CURRENT_SITE`

**Antes:**
```php
define( 'DOMAIN_CURRENT_SITE', 'localhost:8080' );
```

**Después:**
```php
define( 'DOMAIN_CURRENT_SITE', getenv_docker('DOMAIN_CURRENT_SITE', 'localhost:8080') );
```

**Impacto:**
- ✅ Ahora se puede sobrescribir desde variables de entorno
- ✅ Compatible con diferentes entornos de producción
- ✅ Mantiene fallback para debugging local

### 2. Docker Compose Port Mapping

**Antes:**
```yaml
ports:
  - "8080:80"
```

**Después:**
```yaml
ports:
  - "80:80"
```

**Impacto:**
- ✅ Mapea puerto 80 de la máquina host directamente
- ✅ Más estándar y compatible
- ✅ Facilita pruebas con curl y herramientas externas

## 🎯 Configuración Recomendada para Producción

### Variables de Entorno (`.env`)

```env
# Base
DOMAIN_CURRENT_SITE=yourdomain.com
SUBDOMAIN_INSTALL=false
PATH_CURRENT_SITE=/
SITE_ID_CURRENT_SITE=1
BLOG_ID_CURRENT_SITE=1

# Database
WORDPRESS_DB_HOST=172.17.0.1:3306
WORDPRESS_DB_USER=root
WORDPRESS_DB_PASSWORD=strong_password_here
WORDPRESS_DB_NAME=ms_production

# Security
WORDPRESS_DEBUG=false
WORDPRESS_TABLE_PREFIX=wp_

# Performance
WORDPRESS_MEMORY_LIMIT=256M
WORDPRESS_MAX_INPUT_SIZE=10M
```

### Docker Compose Optimizado

```yaml
version: '3.8'

services:
  wordpress:
    image: wordpress:php8.4
    restart: always
    ports:
      - "80:80"
    environment:
      - WORDPRESS_DB_HOST=172.17.0.1:3306
      - WORDPRESS_DB_USER=root
      - WORDPRESS_DB_PASSWORD=${WORDPRESS_DB_PASSWORD}
      - WORDPRESS_DB_NAME=ms_production
      - WORDPRESS_DEBUG=false
      - WORDPRESS_TABLE_PREFIX=wp_
    volumes:
      - ./wordpress:/var/www/html
      - ./uploads:/var/www/html/wp-content/uploads
    networks:
      - wp_network

  mysql:
    image: mysql:8.0
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: ${WORDPRESS_DB_PASSWORD}
      MYSQL_DATABASE: ms_production
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - wp_network

volumes:
  mysql_data:

networks:
  wp_network:
    driver: bridge
```

## 🔐 Seguridad en Producción

### 1. Kadence Security

- ✅ Configuración actual: XML-RPC deshabilitado
- ✅ Seguridad de archivos activada
- ✅ Browsing de directorios deshabilitado
- **Recomendación**: Considerar habilitar rate limiting para API

### 2. Autenticación

- ✅ Secret keys generadas (revisar en producción)
- ⚠️ `AUTH_KEY`, `SECURE_AUTH_KEY`, etc. deben ser cambiados
- **Acción**: Generar nuevas keys usando `https://api.wordpress.org/secret-key/1.1/salt/`

### 3. SSL/TLS

- ⚠️ Configuración SSL no verificada
- **Recomendación**: Usar Let's Encrypt con Certbot
- **Acción**: Configurar reverse proxy (nginx, traefik)

## 📊 Rendimiento

### Opciones Recomendadas

| Opción | Valor | Impacto |
|--------|-------|---------|
| `WORDPRESS_MEMORY_LIMIT` | 256M | Evita OOM en producción |
| `WORDPRESS_MAX_INPUT_SIZE` | 10M | Para uploads y formularios |
| `WP_POST_REVISIONS` | 3 | Control de versiones |
| `WP_AUTODRIVE` | true | Mejora rutas de archivos |

### Caching

| Estrategia | Herramienta | Estado |
|------------|-------------|--------|
| Object cache | Redis/Memcached | ⏳ Pendiente |
| Page cache | WP Super Cache / W3 Total Cache | ⏳ Pendiente |
| CDN | KeyCDN / Cloudflare | ⏳ Pendiente |
| Browser cache | Headers | ✅ Funcional |

## 🚦 Checklist de Pre-Deploy

- [x] Corregir hard-coded `DOMAIN_CURRENT_SITE`
- [x] Establecer puerto estándar (80)
- [ ] Generar nuevas secret keys
- [ ] Configurar SSL/TLS
- [ ] Configurar variables de entorno
- [ ] Documentar dependencias externas
- [ ] Configurar backups automáticos
- [ ] Configurar monitoreo
- [ ] Configurar logging
- [ ] Configurar alertas

## 🔄 Rollback Plan

### 1. Si la migración falla

```bash
# Revertir a PHP 7.4 (o anterior)
docker-compose build --no-cache
docker-compose up -d

# Si persisten errores:
docker exec wordpress wp core upgrade --allow-root
```

### 2. Si hay errores de compatibilidad

```bash
# Desactivar plugins sospechosos
docker exec wordpress wp plugin deactivate --all --skip-plugins=mu-plugins --allow-root

# Verificar errores
docker exec wordpress tail -f wp-content/debug.log 2>/dev/null || docker exec wordpress php -r "require 'wp-load.php'; error_log(...);"
```

### 3. Si la base de datos es problemática

```bash
# Backup antes de cambios
docker exec wordpress wp db export production_backup.sql --allow-root

# Restaurar desde backup
docker exec wordpress wp db import production_backup.sql --allow-root
```

## 📈 Métricas de Éxito

| Métrica | Objetivo | Método |
|---------|----------|--------|
| Tiempos de respuesta | < 200ms | GTmetrix / WebPageTest |
| Tiempos de carga | < 2.5s | PageSpeed Insights |
| Disponibilidad | 99.9% | Uptime monitoring |
| Errores fatales | 0 | Error logs |
| Errores de PHP | < 5/día | Error logs |
| Tiempo de despliegue | < 30 min | Rollback time |

## 🎯 Próximos Pasos

1. **Configurar variables de entorno** para producción
2. **Generar nuevas secret keys** seguras
3. **Configurar backups** automáticos (diarios)
4. **Configurar monitoreo** de recursos y errores
5. **Documentar procedimientos** de rollback
6. **Realizar pruebas** de integración en staging
7. **Ejecutar despliegue** en horario de bajo tráfico
8. **Monitorear 24-48 horas** post-deploy

---
*Generado el 01 Dic 2026 para la migración a PHP 8.4*
