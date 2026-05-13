## 2026-05-13 - [Keyboard Focus Management]
**Learning:** Browsers like Chrome and Safari do not automatically shift keyboard focus to non-interactive elements (like a div or main) even when targeted by a fragment identifier (#main-content). Adding 'tabindex="-1"' to the target container is essential for a functional 'Skip to content' feature.
**Action:** Always include 'tabindex="-1"' on targets of internal skip-links or navigation jumps.
