<?php
function replaceInDir($dir, $old, $new) {
    $files = glob($dir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $newContent = str_replace($old, $new, $content);
        if ($content !== $newContent) {
            file_put_contents($file, $newContent);
            echo "Updated: $file\n";
        }
    }
}

// Root files
replaceInDir(__DIR__, "'database/db.php'", "'database/db.php'");
replaceInDir(__DIR__, '"database/db.php"', '"database/db.php"');

// Admin files
replaceInDir(__DIR__ . '/admin', "'database/db.php'", "'../database/db.php'");
replaceInDir(__DIR__ . '/admin', '"database/db.php"', '"../database/db.php"');

// Student files
replaceInDir(__DIR__ . '/student', "'database/db.php'", "'../database/db.php'");
replaceInDir(__DIR__ . '/student', '"database/db.php"', '"../database/db.php"');

echo "Replacement done.\n";
?>
