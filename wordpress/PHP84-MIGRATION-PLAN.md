# WordPress PHP 8.4 Migration Plan

## Project Overview
- **WordPress Multisite** (path-based subdomains)
- **PHP 8.4 Migration** - Staging rollout to production (Pressable hosting)
- **Table prefix**: `wp_` (configurable via env)
- **Themes**: Divi, Twenty Fifteen/Fourteen/Sixteen
- **Plugins**: Better WP Security, Monarch, Classic Editor, WordPress Importer, WordPress MU Domain Mapping, Brizy
- **Custom Plugins**: vocento-analytics, configurador-eventos, pidecita-prescripcion-reserva, voc-abc-salud, voc-gistau, voc-premios-*

## PHP 8.4 Key Changes & Compatibility Concerns

### 1. **Properties Without Type Declarations (PHP 8.3 → 8.4)**
- ✅ WordPress core already uses this
- ✅ Plugin code should be compatible

### 2. **Typed Properties Must Be Declared (PHP 8.4)**
- ❗️ **CRITICAL**: Properties without type declarations in classes will cause fatal errors
- Need to audit all custom plugin classes

### 3. **Constructor Property Promotion Enhancements**
- ✅ WordPress core compatible
- ❗️ Check custom plugins for constructor promotion usage

### 4. **Union Types for Parameters**
- ✅ WordPress core compatible
- ❗️ Check parameter definitions in custom code

### 5. **Void Return Type (PHP 8.4)**
- ✅ WordPress core compatible

### 6. **Attributes (PHP 8.2+)**
- ✅ WordPress core compatible
- ❗️ Check if custom plugins use attributes

### 7. **Fibonacci/Random Number Generators**
- ✅ WordPress core compatible

### 8. **Match Expression Enhancement**
- ✅ WordPress core compatible

### 9. **Enum Properties**
- ✅ WordPress core compatible

### 10. **Union Types for Exception Classes**
- ✅ WordPress core compatible

## Audit Scope

### Files to Audit
1. **Custom Plugins** (if available)
2. **Plugin Code** (Better WP Security, Monarch, Classic Editor)
3. **Theme Code** (Divi, custom themes)
4. **wp-config.php** (hard-coded localhost references)

### Critical Findings So Far

#### 1. Hard-coded Domain
```php
define( 'DOMAIN_CURRENT_SITE', 'localhost:8080' );
```
- ✅ **CRITICAL**: Will break when deployed to production
- **Fix**: Use `getenv_docker('WORDPRESS_DOMAIN', 'localhost:8080')`

#### 2. Plugin Version Requirements
- Classic Editor requires PHP 5.2.4 (outdated)
- Monarch version 1.2.7.1 (outdated)

## Migration Phases

### Phase 1: Code Audit & Risk Assessment
- [x] Inventory all PHP files
- [ ] Audit for PHP 8.4 incompatibilities
- [ ] Identify hard-coded values
- [ ] Flag deprecated WordPress functions

### Phase 2: Plugin & Theme Optimization
- [ ] Update/replace incompatible plugins
- [ ] Refactor theme code
- [ ] Fix hard-coded values

### Phase 3: Database Migration
- [ ] Export current data
- [ ] Verify table structure compatibility
- [ ] Handle custom table prefixes

### Phase 4: Deployment & Testing
- [ ] Staging deployment
- [ ] Performance testing (GTmetrix/PageSpeed)
- [ ] Functional testing (frontend/backend/ecommerce)
- [ ] Integration testing (Mailchimp, Google Analytics)

### Phase 5: Production Rollout
- [ ] Production deployment
- [ ] 24-48h monitoring
- [ ] Error tracking

## Risk Matrix

| Component | Risk Level | Notes |
|-----------|------------|-------|
| Custom Plugins | 🔴 HIGH | Need to review vocento-* plugins |
| Better WP Security | 🟢 LOW | Actively maintained |
| Monarch | 🟡 MEDIUM | Outdated, check compatibility |
| Classic Editor | 🟢 LOW | Well-maintained |
| Divi Theme | 🟢 LOW | Commercial theme, well-supported |
| WordPress Core | 🟢 LOW | Already PHP 8.4 compatible |

## Immediate Actions

1. ✅ **Create staging environment** (Pressable)
2. ✅ **Export current database** (with custom prefix handling)
3. ✅ **Inventory custom plugins** (locate vocento-* plugins)
4. ⏳ **Begin PHP 8.4 compatibility audit**
5. ⏳ **Fix hard-coded localhost references**

## Tools & Commands

- `php -v` → Verify PHP version
- `WP_DEBUG=1` → Enable debugging
- GTmetrix / PageSpeed Insights → Performance
- Site Health check → Diagnostics

## Contact & Notes

- **Staging**: `localhost:8080`
- **Production**: Pressable hosting
- **Migration Orchestrator**: Coordinates full migration
- **PHP 8.4 Auditor**: Identifies incompatibilities
- **Migration Planner**: Designs step-by-step implementation

---

*Last updated: Dec 09, 2026*
