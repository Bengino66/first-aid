## 2025-05-15 - Initial Audit and Accessibility Baseline
**Learning:** The application lacks basic keyboard accessibility features like skip-to-content links and visible focus indicators, which are critical for users with motor disabilities and those using screen readers. The search interface also lacks proper ARIA roles and labels.
**Action:** Implement a "Skip to main content" pattern, add global `:focus-visible` styles, and enhance the search form with ARIA attributes to improve overall accessibility.
