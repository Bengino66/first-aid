## 2025-05-14 - Global Accessibility Foundation
**Learning:** Legacy PHP/CSS applications often lack basic keyboard navigation and focus indicators, making them inaccessible to power users and those with assistive tech. A "Skip to content" link combined with a high-contrast global :focus-visible style provides immediate, high-impact accessibility wins with minimal code.
**Action:** Always implement a hidden-until-focused .skip-link and global *:focus-visible { outline: ... } as a baseline for any UX/UI work in this repository.
