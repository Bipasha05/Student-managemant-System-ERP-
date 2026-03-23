<?php

function auditAndFix($dir, $depth) {
    if (!is_dir($dir)) return;
    $files = glob($dir . '/*.php');
    $rootPrefix = ($depth == 0) ? '' : str_repeat('../', $depth);
    $dbPath = $rootPrefix . 'database/db.php';
    
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $original = $content;
        
        // 1. Database Include
        $content = preg_replace("/(include|require)(_once)?\s+['\"](\.\.\/)*database\/db\.php['\"]/", "$1$2 '{$dbPath}'", $content);
        $content = preg_replace("/(include|require)(_once)?\s+['\"]db\.php['\"]/", "$1$2 '{$dbPath}'", $content);
        
        // 2. CSS/JS
        $content = preg_replace('/href\s*=\s*["\'](\.\.\/)*style\.css["\']/', 'href="' . $rootPrefix . 'style.css"', $content);
        $content = preg_replace('/src\s*=\s*["\'](\.\.\/)*theme\.js["\']/', 'src="' . $rootPrefix . 'theme.js"', $content);
        
        // 3. Root Level Files (logout, messages, index, study_vault, view_student_profile)
        $rootFiles = ['logout.php', 'messages.php', 'index.php', 'study_vault.php', 'view_student_profile.php'];
        foreach ($rootFiles as $rf) {
            $content = preg_replace('/href\s*=\s*["\'](\.\.\/)*' . preg_quote($rf) . '["\']/', 'href="' . $rootPrefix . $rf . '"', $content);
            $content = preg_replace('/redirect\(\s*["\'](\.\.\/)*' . preg_quote($rf) . '["\']\s*\)/', 'redirect("' . $rootPrefix . $rf . '")', $content);
        }
        
        // 4. Admin Files (from root or admin)
        if ($depth == 0) {
            // In root, admin files are in admin/
            $adminFiles = ['admin_login.php', 'admin_dashboard.php', 'view_all_students.php', 'manage_fees.php', 'import_students.php'];
            foreach ($adminFiles as $af) {
                 $content = preg_replace('/href\s*=\s*["\']' . preg_quote($af) . '["\']/', 'href="admin/' . $af . '"', $content);
                 $content = preg_replace('/redirect\(\s*["\']' . preg_quote($af) . '["\']\s*\)/', 'redirect("admin/' . $af . '")', $content);
            }
        } else if (basename($dir) == 'admin') {
            // In admin, admin files are local
            $adminFiles = ['admin_login.php', 'admin_dashboard.php', 'view_all_students.php', 'manage_fees.php', 'import_students.php'];
            foreach ($adminFiles as $af) {
                 $content = preg_replace('/href\s*=\s*["\']\.\.\/admin\/' . preg_quote($af) . '["\']/', 'href="' . $af . '"', $content);
            }
        }
        
        // 5. Student Files
        if ($depth == 0) {
             $content = preg_replace('/href\s*=\s*["\']student_login\.php["\']/', 'href="student/student_login.php"', $content);
             $content = preg_replace('/href\s*=\s*["\']student_dashboard\.php["\']/', 'href="student/student_dashboard.php"', $content);
        }

        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Fixed: $file\n";
        }
    }
}

echo "Starting Deep Audit...\n";
auditAndFix(__DIR__, 0);
auditAndFix(__DIR__ . '/admin', 1);
auditAndFix(__DIR__ . '/student', 1);
echo "Audit Complete.\n";
?>
