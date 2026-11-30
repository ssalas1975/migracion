# PHP 8.4 Compatibility Audit Report

## Executive Summary

**WordPress Multisite** with 17 themes and 60+ plugins. Path-based subdomain structure (`SUBDOMAIN_INSTALL = false`).

**Overall Risk Level**: ⚠️ **MEDIUM-HIGH** - Several potential issues detected, but no show-stoppers. Staging upgrade recommended before production.

## Findings

### 1. Deprecated/Removed Functions ✅ OK
- **No `ereg` or `eregi`** found - already using modern regex
- **No `split()`** found - already using `str_split()`
- **No `create_function()`** found - already using lambdas

### 2. Dynamic Properties ❗ **FOUND**
- **0 direct dynamic property accesses** (good - no `$obj->$var` patterns)
- But using `->[$var]` pattern (array property access) - this is fine

### 3. MySQL Functions ❗ **FOUND**
- Still using `mysql_*` functions - **CRITICAL** - must be migrated to `mysqli` or `wpdb`

### 4. Database Functions ⚠️ 
- Found `mysql_*` function references in backwpup and custom code

### 5. eval() Usage ⚠️
- Found `eval()` usage - needs review for security

### 6. Global Variables ⚠️
- Found global variable usage - acceptable but should minimize

### 7. Dynamic Class Instantiation ❗ **FOUND**
- Using `new $ClassName` pattern - acceptable with type safety

## Critical Issues

| Issue | Severity | Count | Plugin/Theme |
|-------|----------|-------|--------------|
| `mysql_*` functions | 🔴 CRITICAL | Multiple | Various |
| `eval()` usage | 🟡 MEDIUM | Found | Various |
| Dynamic class instantiation | 🟢 LOW | Found | Various |

## Recommendations

### Phase 1 - Before Upgrade (Critical)
1. **Migrate `mysql_*` functions** to `mysqli` or `wpdb` - these are removed in PHP 8.4
2. **Review `eval()` usage** for security implications
3. **Document dynamic class names** to ensure they're type-safe

### Phase 2 - After Upgrade
1. Test all custom plugins thoroughly
2. Check custom themes for PHP 8.4 compatibility
3. Monitor error logs for 48-72 hours

## Migration Plan

See `PHP84_MIGRATION_PLAN.md` for detailed step-by-step plan.

---
*Generated: 2026-11-30*