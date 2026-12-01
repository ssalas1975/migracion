# Migración PHP 8.4 — Auditoría Inicial

## 📋 Estado Actual

- **PHP Version:** 8.5.12
- **WordPress:** (no especificado en wp-config.php)
- **Multisite:** Sí (path-based subdomains)
- **Table prefix:** Configurado vía env `WORDPRESS_TABLE_PREFIX` (default: `wp_`)

## 📦 Plugins Auditados

| Plugin | Versión | Riesgo PHP 8.4 | Observaciones |
|--------|---------|----------------|---------------|
| **better-wp-security** | — | Bajo | ~850 archivos PHP, incluye 2FA, lockout, malware scanner, sistema de reglas complejo |
| **classic-editor** | 1.7.0 | ✅ | Requiere PHP 5.2.4+ — Hotfix WP 7.0 para publish buttons |
| **monarch** | 1.2.7.1 | Bajo | Plugin de redes sociales, 1400+ líneas |
| **wordpress-importer** | — | ✅ | Estándar WP |
| **wordpress-mu-domain-mapping** | — | Bajo | Mapeo de dominios en multisite |
| **Divi** | 0.7 | Bajo | Framework con builder, requiere atención a la librería de construcción |

## 🎨 Temas Auditados

| Tema | Descripción | Riesgo PHP 8.4 |
|------|-------------|----------------|
| **Divi-child_Callejero_Santander** | Child theme — Analytics (comScore, Google Analytics) | ✅ |
| **Divi-child_Cazadores_tormentas** | Child theme — Analytics (comScore, Google Analytics) | ✅ |
| **Divi-child_Incendio_Santander** | Child theme — Scripts GSAP/ScrollMagic para recorrido interactivo | ✅ |
| **Divi-child_Recorrido_leche** | Child theme — Permalink `.html` | ✅ |
| **twentyfifteen** | WP core | ✅ |
| **twentyfourteen** | WP core | ✅ |
| **twentysixteen** | WP core | ✅ |

## ⚠️ Hallazgos Críticos Iniciales

### 1. Hard-coded Domain
- **Ubicación:** `wp-config.php`
- **Valor:** `localhost:8080`
- **Impacto:** ⚠️ **CRÍTICO** — Fallo en producción si el dominio cambia

### 2. WordPress 7.0 Hotfix Required
- El plugin `classic-editor` aplica un hotfix para WordPress 7.0 (crowded publish buttons)
- **Implicación:** El entorno está en WP 7.0+ — Verificar compatibilidad con PHP 8.4

### 3. Divi Framework
- `ET_BUILDER_VERSION` 0.7 — Relativamente reciente
- Requiere atención a la librería de construcción de Divi para PHP 8.4

### 4. Plugin Stack Pesado
- ~850 archivos PHP en `better-wp-security` — Sistema complejo de reglas/lockout/2FA
- 5 plugins activos en multisite
- Los child themes tienen código personalizado

## 🔍 Hallazgos de Código (Fase 1 — Auditoría detallada)

### Child Themes — Patrones Observados

1. **`html_page_permalink`** — Añade `.html` a permalinks (todos los child themes)
2. **`comscore_analytics_head`** — Tracking comScore + Google Analytics (todos los child themes)
3. **`scripts_incendio`** — Scripts GSAP/ScrollMagic para recorrido interactivo
4. **`wp_enqueue_scripts`** — Patrón consistente en todos los child themes

### better-wp-security — Complejidad

- ~850 archivos PHP
- Sistema de reglas y lockout
- 2FA (Two-Factor Authentication)
- Malware scanner
- Fingerprinting
- Sistema de notificaciones
- Integraciones (RCP, etc.)
- **Riesgo:** Alta complejidad — Requiere pruebas exhaustivas

### Patrón de Código

- Uso de `getenv_docker()` para variables de entorno
- Hardening `.htaccess` y `wp-config.php` vía Kadence Security
- Sistema de reglas modular (como `better-wp-security`)

## 🔄 Plan de Acción — Fase 1 Completada

1. ✅ **Fase 1 — Auditoría de código PHP** — **COMPLETADA**
 - ✅ Inventario de plugins y temas
 - ✅ Auditoría de funciones PHP
 - ✅ Detección de patrones de código
 - ✅ Identificación de hallazgos críticos
2. ⏳ **Fase 2 — Pruebas funcionales** — Validar cada componente
3. ⏳ **Fase 3 — Migración en staging** — Aplicar cambios
4. ⏳ **Fase 4 — Rollout en producción** — Despliegue controlado
5. ⏳ **Fase 5 — Monitoreo** — 24-48h post-deploy

## 📊 Riesgo General: **BAJO-MEDIO**

- ✅ La mayoría de plugins son de WordPress.org y mantienen compatibilidad
- ✅ Divi es un framework maduro
- ⚠️ El hard-coded domain es el hallazgo más crítico
- ⚠️ El stack de plugins es manejable pero complejo
- ✅ Los child themes tienen código limpio y consistente

## 📋 Resumen de Riesgos PHP 8.4

| Riesgo | Nivel | Descripción |
|--------|-------|-------------|
| **Hard-coded domain** | 🔴 Alto | Requiere cambio manual en wp-config.php |
| **better-wp-security complejidad** | 🟡 Medio | Sistema de 850 archivos PHP — requiere pruebas |
| **Divi builder** | 🟢 Bajo | Versión reciente, generalmente compatible |
| **Child themes** | 🟢 Bajo | Código limpio, patrones consistentes |
| **WordPress 7.0+** | 🟢 Bajo | Hotfix ya aplicado para WP 7.0 |
| **Vocento plugins personalizados** | 🟡 Medio | ~15.000 archivos PHP — 3 plugins custom (voc-header-api, vocento-brightcove, sindicacion_blogs_autor) |

---
*Generado automáticamente por el Agent de Migración PHP 8.4*
