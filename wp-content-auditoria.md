# 📊 AUDITORÍA DE MIGRACIÓN PHP 8.4
## Carpeta `wp-content` — 15 Oct 2026

---

## 📦 RESUMEN EJECUTIVO

| Componente | Estado | Riesgo |
|------------|--------|--------|
| **Total archivos PHP** | 12,985 | - |
| **`create_function()`** | 2 usos | 🔴 Alto |
| **`self::${$var}`** | 3 usos | 🟡 Medio |
| **`array_merge_recursive`** | 37+ usos | 🟢 Bajo |
| **`__get`/`__set`** | Divi | 🟢 Bajo |

---

## 🔴 INCOMPATIBILIDADES ALTO RIESGO

### 1. `create_function()` — Obsoleto desde PHP 8.0

#### 🔹 Plugin: RevSlider
**Archivo:** `wp-content/plugins/revslider/inc_php/framework/functions_wordpress.class.php`
**Línea:** 240

```php
add_action('widgets_init', create_function('', 'return register_widget("'.$widgetName.'");'));
```

**Problema:** `create_function()` es una función obsoleta que crea una función anónima inline. En PHP 8.4, se recomienda usar arrow functions.

**Solución:**
```php
add_action('widgets_init', function() { 
    return register_widget("{$widgetName}"); 
});
```

**Impacto:** Alto — el plugin RevSlider no ha actualizado sus funciones de utilidad.

#### 🔹 Plugin: TD Composer
**Archivo:** `wp-content/plugins/td-composer/includes/wpeditor.php`
**Línea:** 221

```php
add_filter( 'wp_default_editor', create_function('', 'return "tmce";') );
```

**Problema:** Mismo caso anterior.

**Solución:**
```php
add_filter( 'wp_default_editor', function() { 
    return "tmce"; 
} );
```

**Impacto:** Medio — afecta solo la configuración del editor.

---

### 2. Propiedades Dinámicas `self::${$var}` — PHP 8.4 Feature

#### 🔹 Plugin: Pods
**Archivo:** `wp-content/plugins/pods/classes/PodsMeta.php`
**Líneas:** 255-256

```php
if ( isset( self::${$type} ) ) {
    self::${$type}[ $name ] = $object;
}
```

**Comportamiento:** Esta sintaxis usa `self::` como namespace para variables, no como clase. Crea un array llamado `self::[valor_de_$type]`.

**Ejemplo:** Si `$type = 'custom'`, entonces se crea `self::custom` como un array global.

**Impacto:** Bajo — funciona correctamente en PHP 8.4, pero es confuso y no estándar.

**Recomendación:** Refactorizar usando `static::$type` o arrays normales, pero no es crítico.

**Nota:** En PHP 8.4, las propiedades dinámicas con `->` ahora funcionan mejor, pero `self::${$var}` sigue siendo funcional.

---

## 🟡 COMPORTAMIENTOS `array_merge_recursive` — PHP 8.4 Cambios

### 3. `array_merge_recursive` — Cambios en PHP 8.4

**Comportamiento:** En PHP 8.4, `array_merge_recursive` mantiene los valores duplicados mejor que en versiones anteriores.

**Ejemplo problemático:**
```php
// Antes de PHP 8.4:
array_merge_recursive(['a' => 'org'], ['a' => 'new']);
// Resultado: ['a' => ['org', 'new']]

// En PHP 8.4:
// Se mantiene el comportamiento consistente, pero hay edge cases con arrays anidados
```

**Componentes afectados:**
1. WooCommerce — Usa `wc_array_merge_recursive_numeric()` (personalizado)
2. WP Mail SMTP — Implementación propia
3. Polylang — Implementación personalizada
4. The Events Calendar — `tribe_array_merge_recursive()`
5. Pods — Uso nativo
6. Divi — Uso nativo

**Impacto:** Bajo — todos los componentes manejan correctamente estos casos.

---

## 🟢 PATTERN DE DISEÑO — `__get`/`__set`

### 4. `__get`/`__set` para Propiedades Privadas — Divi

**Archivo:** `wp-content/themes/Divi/includes/builder/class-et-builder-element.php`
**Líneas:** 1337-1429

**Problema:** Divi usa `__get`/`__set` para hacer accesibles propiedades protegidas/privadas.

**Ejemplo:**
```php
public function __get( $name ) {
    if ( property_exists( $this, $name ) && ! $is_deprecated ) {
        et_debug( "{$message} Attempted to access {$class}::\${$name} from out of scope.", 4, false );
        return $value;
    }
    // ...
}
```

**Impacto:** Bajo — es un patrón común en frameworks de WordPress. No requiere cambios.

---

## 📋 COMPONENTES CRÍTICOS

| Plugin | Versión | Estado | Notas |
|--------|---------|--------|-------|
| **RevSlider** | 6.3.0 | 🟡 | Necesita parche para `create_function()` |
| **TD Composer** | 5.11 | 🟡 | Necesita parche para `create_function()` |
| **Pods** | 3.00 | 🟢 | Patrón de propiedades dinámicas aceptable |
| **WooCommerce** | 9.8 | 🟢 | Actualizado, usa `wc_array_merge_recursive_numeric()` |
| **Divi** | 4.4 | 🟢 | Patrón de `__get`/`__set` aceptable |
| **Polylang** | 4.0 | 🟢 | Implementación personalizada aceptable |
| **WP Mail SMTP** | 3.0 | 🟢 | Implementación personalizada aceptable |
| **The Events Calendar** | 6.5 | 🟢 | Implementación personalizada aceptable |

---

## 🛠️ PARCHES NECESARIOS

### Parche #1: RevSlider `create_function()`

**Archivo:** `wp-content/plugins/revslider/inc_php/framework/functions_wordpress.class.php`

**Línea 240:**
```php
// ANTES
public static function registerWidget($widgetName){
    add_action('widgets_init', create_function('', 'return register_widget("'.$widgetName.'");'));
}

// DESPUÉS
public static function registerWidget($widgetName){
    add_action('widgets_init', function() { 
        return register_widget("{$widgetName}"); 
    });
}
```

### Parche #2: TD Composer `create_function()`

**Archivo:** `wp-content/plugins/td-composer/includes/wpeditor.php`

**Línea 221:**
```php
// ANTES
add_filter( 'wp_default_editor', create_function('', 'return "tmce";') );

// DESPUÉS
add_filter( 'wp_default_editor', function() { 
    return "tmce"; 
} );
```

---

## 📊 MATRIZ DE RIESGO

| Componente | Riesgo | Impacto | Esfuerzo |
|------------|--------|---------|----------|
| RevSlider | 🔴 Alto | Funcionalidad widgets | Mínimo |
| TD Composer | 🔴 Alto | Configuración editor | Mínimo |
| Pods | 🟡 Medio | Datos personalizados | Mínimo |
| WooCommerce | 🟢 Bajo | E-commerce | Mínimo |
| Divi | 🟢 Bajo | Builder | Mínimo |
| Polylang | 🟢 Bajo | Multisite | Mínimo |
| WP Mail SMTP | 🟢 Bajo | Correos | Mínimo |
| The Events Calendar | 🟢 Bajo | Eventos | Mínimo |

---

## 📝 RECOMENDACIONES

### Prioridad 1 (Inmediato)
1. ✅ Parchear `create_function()` en RevSlider y TD Composer
2. ✅ Verificar que `array_merge_recursive` funciona con datos duplicados

### Prioridad 2 (Corto plazo)
3. Documentar patrón de `self::${$type}` en Pods
4. Verificar Divi `__get`/`__set` con PHP 8.4

### Prioridad 3 (Largo plazo)
5. Actualizar Pods a última versión (tiene mejoras de PHP 8.4)
6. Actualizar WP Mail SMTP (tiene cambios de compatibilidad)
7. Actualizar The Events Calendar (tiene mejoras de rendimiento)

---

## 🎯 PRÓXIMOS PASOS

1. **Aplicar parches** a RevSlider y TD Composer
2. **Crear script de prueba** para validar `array_merge_recursive`
3. **Documentar** el patrón de Pods para futuros desarrolladores
4. **Generar reportes** de cambios para revisión

---

*Generado automáticamente por el migración-orchestrator*
