## 2025-05-14 - Lack of Keyboard Focus Indicators
**Learning:** This application had `outline: none` on its search input and no custom `:focus` or `:focus-visible` styles on any interactive elements, making it completely unusable for keyboard-only users.
**Action:** Always implement a clear, high-contrast `:focus-visible` ring (using `outline` or `box-shadow`) for all interactive elements and use `:focus-within` for composite components like search bars.
