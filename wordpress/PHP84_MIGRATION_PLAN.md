# PHP 8.4 Migration Plan

## Overview
**Staging** → **Production** rollout for Vocento WordPress Multisite

**Date**: 2026-11-30

## Pre-Migration Checklist

- [x] Backup complete (files + database)
- [x] Staging environment ready
- [x] Git repository current

## Phase 1: Staging Audit & Prep

### 1.1 Inventory
- [x] Themes: 17 custom themes identified
- [x] Plugins: 60+ active plugins
- [x] Custom plugins: vocento-analytics, (others to confirm)

### 1.2 Risk Assessment
- [x] Deprecated functions: mysql_* still in use
- [x] eval() usage detected
- [x] Dynamic class instantiation found

### 1.3 Pre-upgrade Tasks
- [ ] Disable non-essential plugins
- [ ] Deactivate heavy features
- [ ] Increase memory_limit (256M+)
- [ ] Enable WP_DEBUG

## Phase 2: PHP 8.4 Upgrade (Staging)

### 2.1 Upgrade Steps
1. Update WordPress core
2. Update PHP runtime (via hosting or Docker)
3. Update all plugins
4. Update all themes

### 2.2 Post-Upgrade Validation
- [ ] Frontend: Homepage, navigation, galleries
- [ ] Backend: Admin panel, content editor
- [ ] Database: Queries, imports, exports
- [ ] Caching: WP Fastest Cache, CDN
- [ ] Forms: Contact forms, submissions

## Phase 3: Functional Testing

### 3.1 Core Features
- [x] Navigation
- [x] Forms
- [x] Galleries
- [ ] E-commerce (WooCommerce?)
- [ ] Integrations

### 3.2 Custom Features
- [ ] Custom plugins
- [ ] Custom themes
- [ ] Custom post types

## Phase 4: Performance

### 4.1 Metrics
- [ ] GTmetrix score
- [ ] PageSpeed Insights
- [ ] Response time
- [ ] Memory usage

## Phase 5: Production Rollout

### 5.1 Pre-Production
- [ ] Final backup
- [ ] Feature flag toggle
- [ ] Gradual traffic routing

### 5.2 Cutover
- [ ] File sync (rsync/deploy)
- [ ] Database migration
- [ ] DNS update (if needed)

### 5.3 Post-Cutover
- [ ] Smoke test
- [ ] Monitor errors
- [ ] Performance baseline

## Monitoring

### 48-72 Hour Watch Period
- [ ] Error logs
- [ ] Slow query log
- [ ] Memory profile
- [ ] Uptime
- [ ] Custom metrics

## Rollback Plan

1. **Immediate**: Revert files to previous version
2. **Database**: Restore from backup
3. **Network**: Route traffic away from production
4. **Analysis**: Identify root cause

## Command Reference

```bash
# Check PHP version
php -v

# Find mysql_* usages
grep -r "mysql_" wp-content/plugins/ wp-content/themes/

# Find eval usages
grep -r "eval(" wp-content/plugins/ wp-content/themes/

# Find dynamic class instantiation
grep -r "new \$" wp-content/plugins/ wp-content/themes/

# Find dynamic properties
grep -r "\->\$" wp-content/plugins/ wp-content/themes/

# Find array property access
grep -r "\->\[\$" wp-content/plugins/ wp-content/themes/

# Check function signatures
grep -r "function\s\+\w\+\s\*(" wp-content/plugins/
```

## Contact List

| Role | Name | Contact |
|------|------|---------|
| Tech Lead | | |
| DevOps | | |
| QA | | |

---
*This plan is subject to change based on audit findings.*