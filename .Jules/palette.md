# Palette's Journal - Critical UX/Accessibility Learnings

This journal records critical UX and accessibility learnings discovered during development.

## 2026-06-25 - Global Accessibility and Search UX Enhancements
**Learning:** Adding a global `*:focus-visible` style and semantic ARIA attributes significantly improves keyboard and screen reader accessibility with minimal code impact in legacy PHP/CSS applications. Descriptive `alt` text patterns like "Illustration of [procedure]..." provide much better educational context than generic labels.
**Action:** Always prioritize global focus indicators and semantic search roles in minimalist UI designs to ensure they remain accessible as they scale.
