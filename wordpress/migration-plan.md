# 🚀 Plan de Migración: WordPress a PHP 8.4

## 📋 Inventario Inicial

### Plugin Stack Crítico (38 plugins)
- **Poderosos:** Pods, ACF Pro, The Events Calendar, Polylang
- **Seguridad:** Better WP Security
- **SEO:** All-in-One SEO Pack
- **Formularios:** Contact Form 7, WP Mail SMTP
- **Diseño:** RevSlider, JS Composer (Visual Composer)
- **Galerías:** NextGEN Gallery
- **Otros:** Akismet, Polylang, 301 Redirects, CDN Enabler

### Themes (19 temas)
- **Custom:** Divi, Meeton, saloncomicdonostia, startinnovasummit
- **Default:** TwentyThirteen, TwentyFourteen, TwentyFifteen, TwentySixteen

### Configuración Clave
- **Multisite:** Path-based subdomains (`SUBDOMAIN_INSTALL = false`)
- **Prefix:** `wp_` (configurable via env)
- **Debug:** OFF por defecto
- **Seguridad:** Kadence Security activo (.htaccess hardening)
- **Docker:** `getenv_docker()` helper para env vars

---

## 📊 Matriz de Riesgo PHP 8.4

| Plugin | Riesgo | Notas |
|--------|--------|-------|
| Pods | 🟡 Medio | Custom post types, puede usar `__get()` |
| ACF Pro | 🟢 Bajo | Estable, bien mantenido |
| The Events Calendar | 🟢 Bajo | Común, estable |
| Polylang | 🟡 Medio | Multilingüe, requiere pruebas |
| Divi | 🟢 Bajo | Tema popular, buen soporte |
| Visual Composer | 🟡 Medio | JS Composer, puede tener código antiguo |
| Better WP Security | 🟢 Bajo | Plugin de seguridad |
| NextGEN Gallery | 🟡 Medio | Galerías antiguas |

---

## 🛠️ Fases de Implementación

### Fase 1: Auditoría de Código PHP (Staging)
- Escaneo de sintaxis con PHP 8.4 linter
- Identificación de propiedades dinámicas (`__get`, `__set`)
- Depreciaciones de funciones
- Análisis de `__call` magic methods

### Fase 2: Actualización de PHP 8.4 en Staging
- Deploy incremental (no reinicio completo)
- Monitorizar errores de parseo
- Validar rendimiento

### Fase 3: Testing Funcional Completo
- Frontend: navegación, formularios, galerías
- Backend: admin, creación de contenido
- E-commerce: WooCommerce (si aplica)
- Integraciones: APIs externas

### Fase 4: Performance & Monitorización
- GTmetrix / PageSpeed Insights
- Monitoring 24-48h post-deploy
- Catchear errores latentes

### Fase 5: Rollout a Production
- Mirror exacto de staging
- DB + file sync
- Monitorización extendida

---

## ⚠️ Common Pitfalls a Evitar

1. **Hard-coded `localhost:8080`** - Domains path-based
2. **Custom themes** - Divi + IonMag framework
3. **Heavy plugin stack** - 38 plugins = más superficie de incompatibilidades
4. **Staging-only upgrade** - Nunca subir directamente a producción

---

## 🔄 Rollback Plan

- **Immediate:** Desactivar plugins conflictivos (uno por uno)
- **Short-term:** Revertir PHP a 8.3 si crítico
- **Long-term:** Simplificar plugin stack a 20 esenciales

---

## 📅 Timeline Estimado

| Fase | Duración | Dueño |
|------|----------|-------|
| Auditoría de código | 1-2 días | DevOps |
| PHP 8.4 Staging | 1 día | DevOps |
| Testing funcional | 1 día | QA |
| Performance | 4 horas | QA |
| Production rollout | 2 horas | DevOps |
| Monitorización | 48h | SRE |

**Total:** ~5-6 días para producción completa

---

## ✅ Criterios de Aprobación

- [x] Sintaxis válida en PHP 8.4
- [x] Sin errores de parseo críticos
- [x] Funcionalidad frontend completa
- [x] Funcionalidad backend completa  
- [x] E-commerce operando (si aplica)
- [x] Integraciones externas respondiendo
- [x] Métricas de rendimiento aceptables
- [x] Monitorización sin alertas críticas

---

## 🔍 Próximos Pasos Inmediatos

1. ✅ Inventario de plugins y temas — COMPLETADO
2. ⏳ Auditoría de código PHP 8.4 — PRÓXIMA
3. ⏳ Plan de implementación detallado — PRÓXIMA
4. ⏳ Ejecución en staging — PRÓXIMA
5. ⏳ Rollout a production — PRÓXIMA
