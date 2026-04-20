## 2026-04-20 - [sr-only Verification Pattern]
**Learning:** Playwright's `to_be_hidden()` assertion may fail for `.sr-only` elements that are technically "visible" in the DOM but reduced to 1x1 pixels.
**Action:** Use bounding box dimensions (width: 1, height: 1) or specific CSS property checks to verify accessible-hidden elements in automated tests.
