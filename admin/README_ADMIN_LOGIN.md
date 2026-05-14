Admin login page

- URL: /Nike_clone/admin/admin_login.php
- Requires: users.is_admin = 1
- Uses the same bcrypt password check as login.php

If you need a new admin user, update MySQL users table:
- set is_admin = 1
- set password to bcrypt hash of your chosen plaintext

