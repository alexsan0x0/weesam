<?php
require_once 'config.php';
require_once 'db.php';

try {
    $db = getDB();

    echo "Starting DB migrations...\n";

    $db->exec("ALTER TABLE places ADD COLUMN IF NOT EXISTS images JSONB DEFAULT '[]'::jsonb;");
    echo "Added 'images' column to places.\n";

    $db->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS preferences JSONB DEFAULT '{}'::jsonb;");
    echo "Added 'preferences' column to users.\n";

    $db->exec("CREATE TABLE IF NOT EXISTS reviews (
        id SERIAL PRIMARY KEY,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        place_id VARCHAR(50) NOT NULL REFERENCES places(id) ON DELETE CASCADE,
        rating SMALLINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        images JSONB DEFAULT '[]'::jsonb,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE (user_id, place_id)
    );");
    echo "Created 'reviews' table.\n";

    $db->exec("ALTER TABLE reviews ADD COLUMN IF NOT EXISTS images JSONB DEFAULT '[]'::jsonb;");
    echo "Added 'images' column to reviews.\n";

    echo "All migrations completed successfully!\n";

} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
