## 2026-05-29 - [Search Bar Focus and Accessibility]
**Learning:** For search inputs or elements near container edges where outlines might be clipped (e.g., due to overflow: hidden on parent containers), applying :focus-within to the parent container and adding a box-shadow or border there provides better visible focus feedback than a standard outline on the input itself.
**Action:** Use :focus-within on input containers to provide a more holistic and delightful focus state that avoids clipping and improves spatial awareness.
