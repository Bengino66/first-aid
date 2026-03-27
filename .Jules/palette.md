## 2025-05-14 - Skip Link implementation over sticky headers
**Learning:** For a "Skip to main content" link to be effective and visible when focused over a sticky header, it must use `position: fixed` rather than `absolute`, and a `z-index` higher than the header's own `z-index`. Using a transition on the `top` property (e.g., `-100px` to `0`) provides a smooth visual cue for keyboard users.
**Action:** Always check for `position: sticky` on the main header and ensure the skip link's stacking context is superior.
