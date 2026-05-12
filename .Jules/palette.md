## 2026-05-12 - Skip-to-Content and Focus Management
**Learning:** Keyboard users require a way to bypass repetitive navigation and clear visual feedback for their current focus position. Fragment identifiers (#main-content) require 'tabindex="-1"' on non-interactive targets to reliably shift focus in all modern browsers.
**Action:** Always implement a hidden-until-focused '.skip-link' as the first body element and ensure the target container has a unique ID and 'tabindex="-1"'.
