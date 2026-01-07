# Moxie Labs — Sr WordPress + Modern Frontend Interview Exercise (Starter Repo)

This repo is a **starter project** for a 1-hour, live, hands-on interview.

You will implement a small “Case Studies” feature in WordPress and **choose one UI path**:
- **Path 1 (React / Hybrid):** render the grid with React (fetching from the REST endpoint)
- **Path 2 (Classic WP):** render the grid server-side using `WP_Query`

Elementor is **not required** for the coding portion; we’ll discuss Elementor experience afterward.

---

## Timebox

**60 minutes total**
- ~5 min: repo walkthrough
- ~40–45 min: coding
- ~10–15 min: review & discussion

---

## Local setup (recommended): Docker

### Prereqs
- Docker Desktop
- **Node 18+** only if you choose **Path 1 (React)**

### Start WordPress
From repo root:

```bash
docker compose up -d
```

Open:
- WordPress: http://localhost:8080

### One-time WordPress setup
1. Complete the WordPress installer
2. Activate:
   - **Plugin:** “Moxie Case Studies (Interview Exercise)”
   - **Theme:** “Moxie Interview Theme”
3. Create 3–6 Case Studies in WP Admin (after you register the CPT), and assign categories.

> Tip: The theme’s home page already includes both shortcode variants in `index.php`.

---

## Your tasks

### Part A (Required): WordPress / PHP

Implement in:
`wp-content/plugins/moxie-case-studies/includes/`

1. **Register CPT:** `case_study`  
   File: `post-type.php`
   - `public: true`
   - `supports: title, editor, thumbnail`
   - `show_in_rest: true`
   - `has_archive: true`

2. **Register taxonomy:** `case_study_category`  
   File: `post-type.php`
   - `hierarchical: true`
   - `show_in_rest: true`

3. **REST endpoint:** `GET /wp-json/moxie/v1/case-studies`  
   File: `rest.php`
   - Query params:
     - `limit` (default 6, max 12)
     - `category` (optional slug)
   - Response shape:
     ```json
     [
       {
         "id": 123,
         "title": "Honeygrow Rollout",
         "excerpt": "Multi-location ordering rebuild…",
         "permalink": "https://…",
         "image": { "src": "https://…", "alt": "…" },
         "categories": ["restaurants"]
       }
     ]
     ```

4. **Caching**
   - Cache the response using transients for **5 minutes**
   - Cache key must vary by `limit` + `category`

5. **Correctness & safety**
   - Sanitize input params
   - Escape output derived from WP fields
   - Handle missing thumbnail + alt text gracefully

---

### Part B (Choose ONE): UI rendering

#### Path 1 — React / Hybrid
Frontend scaffold lives in `frontend/`.

1. Run the frontend dev server:

```bash
cd frontend
npm install
npm run dev
```

2. Enable Vite dev mode for WP:
Edit `wp-content/plugins/moxie-case-studies/includes/constants.php` and set:

```php
define('MOXIE_VITE_DEV', true);
```

3. Reload the WordPress page — the React app mounts onto `.moxie-cs-root`.

Optional: build + copy assets to plugin:

```bash
cd frontend
npm run build
npm run copy-to-plugin
```

#### Path 2 — Classic WordPress rendering
Implement server-rendered output in:
`wp-content/plugins/moxie-case-studies/includes/shortcode.php`

Requirements:
- Use `WP_Query` against `case_study`
- Semantic, accessible HTML (e.g., `ul/li`, headings/links)
- Escape output
- Responsive layout (basic CSS already included in plugin)
- Provide an empty state when no results match

---

## Quick testing
Try the endpoint in your browser once implemented:
- http://localhost:8080/wp-json/moxie/v1/case-studies?limit=6
- http://localhost:8080/wp-json/moxie/v1/case-studies?limit=6&category=restaurants

---

## You do NOT need to do
- Install Elementor
- Add auth
- Over-engineer build tooling
- Perfect the design — focus on correctness, safety, and clarity

Good luck — and narrate your thinking as you go.
