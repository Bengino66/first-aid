## 2025-05-14 - Focus Feedback in Minimalist Search Bars
**Learning:** For search bars where the input has no border/background and relies on a styled container (common in minimalist designs), applying focus feedback only to the input is insufficient as it doesn't highlight the entire component's boundaries.
**Action:** Use `:focus-within` on the search container to apply a box-shadow/border that encompasses both the input and the search button, providing a clear visual anchor for keyboard users.
