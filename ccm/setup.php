<?php
// Database Setup Script for SQLite
// CCM - Construction Contracts Management
// Copyright: Anacleto Melo

// This script initializes the SQLite database with all tables and initial data
// Run this file once to set up the database

require_once 'includes/config.php';

echo "Starting database initialization...\n";

try {
    // Read the schema file
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (!file_exists($schemaFile)) {
        die("Schema file not found: $schemaFile\n");
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Split SQL into individual statements
    $statements = explode(';', $sql);
    
    // Execute each statement
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "Database initialized successfully!\n";
    echo "Database file: " . $pdo->query("SELECT 'sqlite:' || file FROM pragma_database_list WHERE name='main'")->fetchColumn() . "\n";
    echo "You can now login with: admin / admin123\n";
    
} catch(PDOException $e) {
    die("Error initializing database: " . $e->getMessage() . "\n");
}
?>
