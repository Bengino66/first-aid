## 2026-06-13 - Search Accessibility and Focus
**Learning:** Legacy forms often lack explicit labels and visible focus indicators, making them difficult for keyboard and screen reader users. Adding a `:focus-within` state to a container provides a larger, more visible focus target than just the input itself.
**Action:** Always wrap icon-only buttons in ARIA labels and use `.sr-only` for necessary but visually redundant labels to maintain a clean UI while ensuring accessibility.
