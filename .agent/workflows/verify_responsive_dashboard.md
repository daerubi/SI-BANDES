---
description: Verify Responsive Dashboard and Role Access
---

1.  **Login as Specific Roles**:
    *   **User**: Login with a standard user account. Verify that you see the "User Dashboard" with "Ajukan Usulan" and "Cek Bansos" cards.
    *   **Admin**: Login with an admin account. Verify you see the "Admin Dashboard" with Statistics and "Menu Cepat".
    *   **Super Admin**: Login with a super admin account. Verify you see extra options like "Manajemen User".

2.  **Verify Responsiveness (Mobile)**:
    *   Open the browser's Developer Tools (F12).
    *   Toggle the "Device Toolbar" (Ctrl+Shift+M).
    *   Select a mobile device (e.g., iPhone 12 or Pixel 5).
    *   **Check Sidebar**: The sidebar should be hidden by default.
    *   **Check Toggle**: Click the "Hamburger" icon (three lines) in the top left. The sidebar should slide in.
    *   **Check Overlay**: Click the dark overlay background to close the sidebar.
    *   **Check Layout**: Dashboard cards should stack vertically (1 column) instead of horizontally (3 columns).

3.  **Verify User Agent Detection**:
    *   The `body` tag in the HTML source should have a class `mobile-device` if you emulate a mobile User-Agent, or `desktop-device` otherwise.
