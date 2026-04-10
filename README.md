# MadeByJack

WordPress block theme built around ACF blocks. No default WordPress blocks exposed to editors — only custom blocks registered in `/blocks`.

**Requirements:** WordPress 6.4+, PHP 8.1+, ACF Pro 6.x+

---

## Structure

```
├── assets/
│   ├── css/
│   │   ├── tokens.css     # Design tokens — edit here first
│   │   ├── global.css     # Reset + layout utilities
│   │   └── editor.css     # Block editor overrides
│   └── js/
│       └── global.js      # Deferred, no-jQuery global script
├── blocks/
│   └── hero/              # Example block — copy this pattern
│       ├── block.json     # Block metadata (name, icon, supports)
│       ├── render.php     # Server-side render template
│       ├── fields.php     # ACF field group (PHP-registered)
│       ├── style.css      # Block CSS (loaded only when block is on page)
│       └── script.js      # Block JS (same conditional loading)
├── inc/
│   ├── setup.php          # Theme supports
│   ├── assets.php         # Enqueue tokens, global CSS/JS, editor CSS
│   ├── blocks.php         # Auto-registers blocks, restricts inserter to acf/* only
│   ├── cleanup.php        # Removes wp-block-library styles, remote patterns, disables posts + comments
│   └── post-types/
│       └── project.php    # Example CPT — duplicate for each new post type
├── parts/
│   ├── header.html        # Header template part
│   └── footer.html        # Footer template part
├── templates/
│   └── index.html         # Catch-all template (add others only when they differ)
├── functions.php
├── theme.json
└── style.css
```

---

## Adding a block

1. Create a folder: `blocks/my-block/`
2. Add the required files (copy from `blocks/hero/` as a starting point):

| File | Purpose |
|---|---|
| `block.json` | Registers the block. Set `"name": "acf/my-block"` |
| `render.php` | PHP template. Access fields via `get_fields()` |
| `fields.php` | Registers the ACF field group in PHP |
| `style.css` | Scoped block CSS — WordPress enqueues this only on pages that use the block |
| `script.js` | Scoped block JS — same conditional loading |

The block is **auto-discovered** — no manual registration needed. `fields.php` is also auto-loaded.

The block will appear in the editor under the **MadeByJack** category.

---

## CSS

`tokens.css` is the single source of truth for all custom properties (colours, type scale, spacing). It is enqueued before `global.css` and `editor.css` so all three files share the same variables.

**Frontend load order:**
1. `tokens.css`
2. `global.css`
3. Per-block `style.css` (only on pages where the block is used)

To change a colour, spacing value, or font — edit `tokens.css` only.

---

## Adding a custom post type

1. Duplicate `inc/post-types/project.php` and rename the file to match your type (e.g. `service.php`)
2. Replace every instance of `project` / `projects` / `Project` / `Projects` with your new type
3. Save — the file is auto-loaded, no further registration needed

> **Note:** Whenever you add or change a post type slug, visit **Settings → Permalinks** and hit Save to flush rewrite rules. WordPress won't resolve the new URLs until this is done.

---

## Disabled WordPress features

| Feature | What's done |
|---|---|
| Comments | Support stripped from all post types, admin menu removed, always closed |
| Posts | Hidden from admin, REST API, frontend queries, and nav menus. Direct URL access redirects to dashboard |

WordPress doesn't allow unregistering built-in post types, so Posts are disabled by setting all visibility flags to `false` on the post type object.

---

## Restricting blocks

The editor inserter is locked to `acf/*` blocks only. A small whitelist of structural core blocks (`core/post-content`, `core/template-part`, `core/group`) is permitted so templates function correctly but are not exposed to editors.

To adjust the whitelist: `inc/blocks.php` → `MBJ_ALLOWED_CORE_BLOCKS`.
