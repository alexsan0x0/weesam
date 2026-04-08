

DATABASE OVERVIEW - Dalili Tourism Platform
============================================

Database: PostgreSQL (hosted on Neon Cloud)
Connection: config.php + db.php (PDO with SSL)

TABLES (3):
-----------
1. users       - id, name, email, password_hash, role (user/admin), created_at
2. places      - id, name (EN/AR), city (EN/AR), category (EN/AR), lat/lng, year, era, image, description (EN/AR)
3. favorites   - id, user_id (FK→users), place_id, created_at (unique per user+place)

FILES:
------
- config.php   : DB credentials, API keys (Maps + Gemini), session/language helpers
- db.php       : PDO connection (singleton), CRUD functions for users/places/favorites
- setup.sql    : CREATE TABLE statements for all 3 tables
- init_db.php  : Runs setup.sql + seeds places from places.json
- migrate.php  : Adds Arabic columns (name_ar, city_ar, etc.) if missing

KEY FEATURES:
- Passwords hashed with password_hash() (bcrypt)
- Bilingual support via paired EN/AR columns
- SSL-required connection to cloud DB
- Foreign key cascade on user deletion
