# cleanup.md

## Absolute Purge: 3D Model & Speech Bubble Removal [EXECUTED]

**Date:** May 28, 2026
**Phase:** Core UI Purged & Optimized — 3D Model Deferred

### Wipe Manifest

| Category | Component | Status |
|----------|-----------|--------|
| **Library** | `@google/model-viewer` script tag (line 9) | Deleted |
| **CSS** | `.avatar-wrap` container styles | Deleted |
| **CSS** | `.avatar` grid wrapper | Deleted |
| **CSS** | `model-viewer` fixed positioning | Deleted |
| **CSS** | `.bubble` cloud shape + pop animation | Deleted |
| **CSS** | `.bubble[data-open]` visibility toggle | Deleted |
| **CSS** | `.bubble::after` / `.bubble .txt` | Deleted |
| **CSS** | Media query `.avatar-wrap` / `.bubble` mobile styles | Deleted |
| **CSS** | `body[data-phase="transition"] .avatar-wrap` reference | Removed |
| **HTML** | `.avatar-wrap` container + `model-viewer` element | Deleted |
| **HTML** | `.bubble` speech bubble div | Deleted |
| **JS** | `bubbleSay()` function | Deleted |
| **JS** | `handleRoute()` (bubble-only wrapper) | Deleted |
| **JS** | `bubbleSay('...')` in `grandTransitionToRoute` | Removed |
| **JS** | `bubbleSay()` calls in submit handler (empty name, no route, catch) | Removed |

### Metrics

| Metric | Before | After | Delta |
|--------|--------|-------|-------|
| Total lines | 582 | 443 | **−139 lines (23.9%)** |
| 3D library imports | 1 | 0 | −100% |
| CSS rule blocks for 3D/bubble | 7 | 0 | −100% |
| DOM elements for 3D/bubble | 4 | 0 | −100% |
| JS functions for 3D/bubble | 2 | 0 | −100% |
| JS bubble trigger calls | 4 | 0 | −100% |
