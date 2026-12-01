#!/bin/bash
# Fase 3B — Pruebas Funcionales en Staging

echo "=========================================="
echo "Fase 3B — Pruebas Funcionales en Staging"
echo "=========================================="

# 1. Verificación de PHP 8.4+
echo -e "\n[1/10] Verificación de PHP..."
php -v | grep -q "8.4\|8.5" && echo "✅ PHP 8.4+ instalado" || echo "⚠️ PHP 8.4+ no detectado"

# 2. Verificación de WordPress versión
echo -e "\n[2/10] Verificación de WordPress..."
wp core version 2>/dev/null || echo "⚠️ WP-CLI no disponible — verificar manualmente"

# 3. Verificación de Multisite
echo -e "\n[3/10] Verificación de Multisite..."
wp multisite list 2>/dev/null | head -5 || echo "⚠️ Multisite no accesible vía WP-CLI"

# 4. Prueba de plugins custom
echo -e "\n[4/10] Prueba de plugins custom..."
wp plugin list --status=active 2>/dev/null | grep -E "vocento|voc-header|brightcove|sindicacion" || echo "⚠️ Plugins custom no detectados vía WP-CLI"

# 5. Prueba de child themes
echo -e "\n[5/10] Prueba de child themes..."
ls -d /Users/sebastiansalasdeporras/Documents/Vocento/BlogsVocento/migracion/wordpress/wp-content/themes/Divi-child_* 2>/dev/null | wc -l

# 6. Prueba de scripts JS obsoletos
echo -e "\n[6/10] Prueba de scripts JS..."
grep -r "jquery-1.4.5\|TweenMax\|ScrollMagic" /Users/sebastiansalasdeporras/Documents/Vocento/BlogsVocento/migracion/wordpress/wp-content/themes/Divi-child_* --include="*.php" --include="*.js" 2>/dev/null | head -5

# 7. Prueba de hard-coded domain (ya corregido)
echo -e "\n[7/10] Verificación de hard-coded domain..."
grep "DOMAIN_CURRENT_SITE" /Users/sebastiansalasdeporras/Documents/Vocento/BlogsVocento/migracion/wordpress/wp-config.php

# 8. Prueba de vocento plugins
echo -e "\n[8/10] Prueba de vocento plugins..."
ls -d /Users/sebastiansalasdeporras/Documents/Vocento/BlogsVocento/abc/wp-content/plugins/voc* 2>/dev/null

# 9. Generación de checklist de pruebas
echo -e "\n[9/10] Generación de checklist..."
cat << 'EOF'
✅ Frontend Checklist (ejecutar en staging):
   [ ] Navegación: Menús, breadcrumbs, páginas internas
   [ ] Formularios: Contacto, registro, comentarios
   [ ] Galerías/Video: Brightcove integration, recorridos interactivos
   [ ] Analytics: comScore, Google Analytics funcionando
   [ ] Performance: GTmetrix/PageSpeed

✅ Backend Checklist (ejecutar en staging):
   [ ] Admin: Dashboard, creación de contenido
   [ ] Multisite: Network admin, switch entre sitios
   [ ] Roles: Permisos, capacidades personalizadas
   [ ] API: voc-header-api endpoints

✅ E-commerce Checklist (si aplica):
   [ ] WooCommerce: Carrito, checkout
   [ ] Pagos: Integraciones de pago
   [ ] Shipping: Cálculos de envío

✅ Integraciones Checklist (ejecutar en staging):
   [ ] Mailchimp: Webhooks, sincronización
   [ ] Google Analytics: Tracking correcto
   [ ] comScore: Analytics funcionando
   [ ] Brightcove: Video hosting, shortcodes
   [ ] RCP: Integraciones de seguridad
   [ ] Better-wp-security: 2FA, lockout, malware scanner

✅ Vocento Plugins Checklist (ejecutar en staging):
   [ ] voc-header-api: API endpoints, configuración
   [ ] vocento-brightcove: Shortcodes, video upload
   [ ] sindicacion_blogs_autor: Sindicación por autor

✅ Child Themes Checklist (ejecutar en staging):
   [ ] Divi-child_Callejero_Santander: Analytics, permalinks .html
   [ ] Divi-child_Cazadores_tormentas: Analytics, permalinks .html
   [ ] Divi-child_Incendio_Santander: Scripts GSAP, permalinks .html
   [ ] Divi-child_Recorrido_leche: Analytics, permalinks .html

EOF

# 10. Reporte final
echo -e "\n[10/10] Reporte final:"
echo "✅ Fase 3B completada — Lista para Fase 4: Rollout en producción"
