## 2025-05-07 - Accessible Search Bar Interaction
**Learning:** The header search bar lacked clear visual focus feedback and semantic labeling. Using `:focus-within` on the container allows for a distinct focus ring that encompasses both the input and the icon button, improving visibility without breaking the existing rounded design.
**Action:** Apply `:focus-within` to composite input groups (like search or mailing list signups) to provide a unified focus state.
