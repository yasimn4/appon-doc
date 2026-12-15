# `ref_` Dynamic Parameters — Beginner Guide

This guide explains **dynamic parameters** (`ref_`) in AppOn: how one tile can *remember* a value, and how another tile, link, form, or template can *use* that value later.

No programming is required. You only fill a small table in the tile dialog.

---

## 1. What problem does this solve?

Imagine a building app with many units. You do **not** want 200 separate “details” buttons (one per unit). You want:

1. The user taps **Unit 402**.
2. The app *remembers*: “the current unit id is 402”.
3. The next screen, API, or form uses that number automatically.

`ref_` is that memory. You write a **placeholder** in a URL or template, and the app fills it in at runtime.

| You type in the admin panel | The app turns it into (example) |
|-----------------------------|----------------------------------|
| `https://api.example.com/details?unitId={ref_unit_id}` | `https://api.example.com/details?unitId=402` |

Think of it as two roles:

- **Sender (producer):** a tile that stores a named bag of values (the **map**).
- **Receiver (consumer):** a link, form, or template that contains `{ref_…}` and reads from that bag.

Built-in placeholders like `{mobile}` or `{appid}` always mean “current user / current app”. `ref_` is for **your own** values (unit id, course id, selected date, and so on).

---

## 2. The placeholder in one sentence

Format:

```text
{ref_<mapKey>_<property>}
```

Example: `{ref_unit_id}`

- `unit` = **map key** (the name of the bag)
- `id` = **property** (one field inside that bag)
- value at runtime = `402`

If the value is nested (an object), use **dots**, not extra underscores:

```text
{ref_unit_address.city}
```

---

## 3. Example 1 — API & web links (unit 402)

**Goal:** tapping a parent tile “Unit 402” makes a child link open the details API for that unit.

### Step A — Sender tile (parent / Simple)

1. Open **Tiles**, create or edit the tile the user taps (often type **Simple** / folder).
2. Go to **Tab 2 — Event configuration**.
3. In **Dynamic parameters (`ref_`)**:
   - **Reference map key:** `unit`
   - Add one pair:
     - Property: `id`
     - Value: `402`

When the user taps this tile, the app stores: bag `unit` → `{ id: "402" }`.

You can add more pairs on the same map (`title`, `floor`, …) if you need them later.

### Step B — Receiver tile (child Link / WebView)

1. Create a child tile (or a template cell) whose event is **Link**, **WebView**, or similar.
2. In the event value (the URL), type:

```text
https://api.example.com/details?unitId={ref_unit_id}
```

3. Save.

**What the user sees:** they tap Unit 402, then the details button. The app replaces `{ref_unit_id}` with `402` and opens:

```text
https://api.example.com/details?unitId=402
```

For another unit, duplicate the sender tile and change only the **value** (`403`, `404`, …). The same child URL keeps working.

---

## 4. Example 2 — Template builder & forms

**Goal:** a list (template) or a form should call an endpoint that includes the unit you already selected.

### Template API (قالب‌ساز)

On a **Template** tile, the API address can include the same placeholder:

```text
https://api.example.com/units/{ref_unit_id}/items
```

After the user has tapped the sender tile, the template loads items for unit 402 only.

Inside a template **child** (text, link, or event data), you can use the same token, for example a button:

```text
https://example.com/pay?unit={ref_unit_id}
```

### Forms (NativeForm / form endpoint)

If a form or request URL should carry the selected unit:

```text
https://api.example.com/forms/123/submit?unitId={ref_unit_id}
```

(Use a sample form id such as `123` — not a real tenant id.)

The form tile does **not** need to re-enter `402`. It reads the bag that the parent (or list item) already published.

### Shortcut tiles

A **Shortcut** can both jump to another tile **and** publish the same map (`key` + `value` object), so the destination page already has `{ref_unit_id}` ready.

---

## 5. Admin panel walkthrough (Tab 2)

In **appon-admin-web**, open **Create / Edit tile**.

1. Tab **Basic & layout** — title, type, cover (as usual).
2. Tab **Event configuration**:
   - Event-specific field (URL, form id, …) if the type needs it.
   - Section **Dynamic parameters (`ref_`)**:
     - **Reference map key** — name of the bag (`unit`, `course`, `dr`, …). **No underscore** in this name.
     - Rows of **Property** + **Value**. Use **Add pair** / trash to add or remove.
     - The hint shows a sample token, e.g. `{ref_unit_id}`.
3. Save.

On **Get / Edit**, the panel reloads map key and pairs from the tile’s stored event data.

**Who fills the table?**

| Tile type | Typical use of Tab 2 `ref_` |
|-----------|-----------------------------|
| Simple / Shortcut | **Sender** — fill map key + pairs |
| Link / WebView / Request | **Receiver** — put `{ref_map_prop}` in the URL; leave the table empty unless this tile is also a sender |
| Template | Receiver in the **API** field; senders are often the tiles the user tapped before |

---

## 6. Best practices and rules

1. **No underscore inside the map key or the property name.**  
   The app splits `{ref_unit_id}` on `_` once: first part = map, second = property.  
   - Good: map `unit`, property `id` → `{ref_unit_id}`  
   - Bad: map `unit_id` or property `building_id` (the split will be wrong).

2. **Nested fields use dots:** `{ref_unit_address.city}` — keep the map key and the first property name free of `_`.

3. **One map name per story.** If the sender uses `unit`, every URL must use `{ref_unit_…}`, not `{ref_Unit_…}` (names are case-sensitive).

4. **Order matters.** The user must tap (or open) the **sender** before the **receiver**. If the bag is empty, the placeholder is replaced with a blank.

5. **Do not put secrets** (passwords, private tokens) in these values. They are delivered to the phone / PWA.

6. **`{ref_…}` is not the same as `{mobile}`.** Built-in keywords are listed in the guidebook page **کلمات کلیدی**. `ref_` is only for maps you define.

7. **Template builder (قالب‌ساز)** can also store `{ref_…}` in child text (`N`) and event strings (`ED`). The runtime is the same engine.

---

## Related pages

- End-user Persian page in this site: [پارامترهای پویا (ref_)](index.php?page=tiles-ref) (after you open the guidebook in the browser).
- Other URL placeholders: [کلمات کلیدی](index.php?page=keywords).
- Engineering notes: `docs/architecture/07_TILES_MANAGEMENT_AND_LAYOUT_ENGINE.md`.
