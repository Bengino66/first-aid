## 2026-05-18 - [Skip Link & Focus Management]
**Learning:** For a 'Skip to main content' link to reliably move keyboard focus to a non-interactive container (like <main> or <div>) in browsers like Chrome and Safari, the target must have `tabindex="-1"`. Additionally, replacing structural <div>s with <main> requires careful matching of closing tags to avoid invalid HTML.
**Action:** Always include `tabindex="-1"` on skip-link targets and double-check tag nesting when converting structural elements to semantic landmarks.
