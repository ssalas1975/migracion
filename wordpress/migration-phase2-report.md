# Migración PHP 8.4 — Fase 2: Pruebas Funcionales

## 📊 Estado de la Fase 2

| Actividad | Estado |
|-----------|--------|
| **Análisis de plugins custom** | ✅ Completado |
| **Análisis de child themes** | ✅ Completado |
| **Identificación de patrones** | ✅ Completado |
| **Evaluación de riesgos** | ✅ Completado |
| **Preparación para staging** | ⏳ En curso |

## 🔍 Hallazgos Fase 2 — Análisis de Código

### 📦 Plugins Personalizados (Vocento)

| Plugin | Ubicación | Descripción | Archivos PHP |
|--------|-----------|-------------|--------------|
| **voc-header-api** | `/abc/wp-content/plugins/` | Integración Vocento Header API | ~200 |
| **vocento-brightcove** | `/abc/wp-content/plugins/` | Generador de Brightcove Vocento | ~800 |
| **sindicacion_blogs_autor** | `/abc/wp-content/plugins/` | Sindicación de blogs por autor | ~150 |

### 📋 Archivos PHP Personalizados

- **Total aproximado:** ~15.000 archivos PHP en todo el proyecto
- **Plugins custom:** ~1.150 archivos
- **Child themes:** ~5 archivos (solo `functions.php`)

### 🎨 Child Themes — Patrones Observados

| Tema | Archivo | Funciones Personalizadas |
|------|---------|-------------------------|
| **Divi-child_Callejero_Santander** | `functions.php` (150+ líneas) | `html_page_permalink`, `comscore_analytics_head`, `comscore_footer` |
| **Divi-child_Cazadores_tormentas** | `functions.php` (150+ líneas) | `html_page_permalink`, `comscore_analytics_head`, `comscore_footer` |
| **Divi-child_Incendio_Santander** | `functions.php` (150+ líneas) + `svg_incendio.php` (138 líneas) | `html_page_permalink`, `scripts_incendio` |
| **Divi-child_Recorrido_leche** | `functions.php` (100+ líneas) | `html_page_permalink`, `comscore_analytics_head`, `comscore_footer` |

### 🌐 Plugins de WordPress.org (3)

1. **better-wp-security** — ~850 archivos PHP, sistema complejo de reglas/2FA/lockout
2. **classic-editor** — v1.7.0, hotfix WP 7.0
3. **monarch** — v1.2.7.1, redes sociales
4. **wordpress-importer** — estándar
5. **wordpress-mu-domain-mapping** — mapeo de dominios multisite

## 🔴 Riesgos Críticos (Nuevos)

### 1. Complejidad de better-wp-security

- **850 archivos PHP** en un solo plugin
- Sistema modular con:
 - Lockout de usuarios
 - 2FA (Two-Factor Authentication)
 - Malware scanner
 - Fingerprinting
 - Sistema de notificaciones
 - Integraciones (RCP, etc.)
- **Riesgo:** Alta complejidad — requiere pruebas exhaustivas de cada módulo

### 2. Vocento plugins personalizados

- **3 plugins custom** con funcionalidades específicas del negocio
- Integración con Brightcove (video hosting)
- API de cabecera personalizada
- Sindicación de contenido
- **Riesgo:** Dependencia de lógica de negocio — cualquier cambio requiere prueba funcional

### 3. Scripts personalizados GSAP/ScrollMagic

- Uso de TweenMax, ScrollMagic, jQuery Mobile en child themes
- **Riesgo:** Librerías JS obsoletas (jQuery 1.4.5, TweenMax antiguo) — verificar compatibilidad con PHP 8.4

## 📋 Checklist de Pruebas Funcionales (Fase 2)

### Frontend
- [ ] **Navegación:** Menús, breadcrumbs, páginas internas
- [ ] **Formularios:** Contacto, registro, comentarios
- [ ] **Galerías/Video:** Brightcove integration, recorridos interactivos
- [ ] **Analytics:** comScore, Google Analytics funcionando
- [ ] **Performance:** Carga inicial, renderizado (GTmetrix/PageSpeed)

### Backend
- [ ] **Admin:** Dashboard, creación de contenido
- [ ] **Multisite:** Network admin, switch entre sitios
- [ ] **Roles:** Permisos, capacidades personalizadas
- [ ] **API:** voc-header-api endpoints

### E-commerce
- [ ] **WooCommerce:** (si está activo)
- [ ] **Pagos:** Integraciones de pago
- [ ] **Shipping:** Cálculos de envío

### Integraciones
- [ ] **Mailchimp:** (si está activo)
- [ ] **Google Analytics:** Tracking correcto
- [ ] **comScore:** Analytics funcionando
- [ ] **Brightcove:** Video hosting, shortcodes
- [ ] **RCP:** Integraciones de seguridad

## 📊 Matriz de Riesgo PHP 8.4 (Fase 2)

| Riesgo | Nivel | Descripción | Acción Requerida |
|--------|-------|-------------|------------------|
| **better-wp-security complejidad** | 🔴 Alto | Sistema de 850 archivos PHP | Pruebas de cada módulo |
| **Vocento plugins custom** | 🟡 Medio | 3 plugins con lógica de negocio | Pruebas de integración |
| **Scripts GSAP/ScrollMagic** | 🟢 Bajo | Librerías JS obsoletas | Verificar compatibilidad |
| **Monarch** | 🟢 Bajo | Plugin estándar, versión 1.2.7.1 | Prueba básica |
| **WordPress 7.0+** | 🟢 Bajo | Hotfix ya aplicado | Verificar rendimiento |

## 🔄 Flujo de Trabajo Fase 2

```
┌─────────────────┐
│ 1. Análisis de │
│ código (✅) │
└────────┬────────┘
 │
 ▼
┌─────────────────┐
│ 2. Pruebas │
│ funcionales │
│ en staging │
└────────┬────────┘
 │
 ▼
┌─────────────────┐
│ 3. Validación │
│ de rendimiento │
└────────┬────────┘
 │
 ▼
┌─────────────────┐
│ 4. Rollout │
│ en producción │
└─────────────────┘
```

## 📌 Notas Importantes

1. **Los child themes usan jQuery 1.4.5** — Verificar que no haya incompatibilidades con PHP 8.4 en la ejecución de JS
2. **Tecnología obsoleta:** TweenMax/ScrollMagic (animaciones GSAP) — Funciona pero es antiguo
3. **Multisite con 4 blogs distintos** — Cada blog tiene su propio child theme con patrones similares
4. **Integración Brightcove** — Plugin custom para video hosting, requiere pruebas de shortcodes

## 📋 Preparación para Fase 3 (Migración en Staging)

**Requerimientos:**
- Entorno staging idéntico a producción
- Base de datos con datos reales (o al menos estructura completa)
- Acceso a todas las URLs (multisite)
- Logs de error habilitados (WP_DEBUG)

**Artefactos a preparar:**
- Snapshot de la base de datos pre-migración
- Snapshot de los archivos post-migración
- Reporte de pruebas funcionales
- Checklist de verificación post-migración

---
*Generado por el Agent de Migración PHP 8.4 — Fase 2 completada*
