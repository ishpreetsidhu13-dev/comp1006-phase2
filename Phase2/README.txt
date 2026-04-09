Resume Builder - Phase 2 (Simple Class Style)

Files changed to match a simpler class-style structure:
- No functions.php file
- No auth.php file
- Session checks written directly in each page
- Simple flash messages use \\$_SESSION['message']
- Simple file upload uses move_uploaded_file()
- Profile image removed

Before using:
1. Import schema.sql into your database
2. Update includes/connect.php for your current server
3. Add your reCAPTCHA site key and secret key in register.php
4. Keep the uploads folder in the project
