<?php
header('Content-Type: text/plain');

$git = 'C:\\Program Files\\Git\\cmd\\git.exe';
$repo_dir = 'c:\\xampp\\htdocs\\project_inventorycvsouvenir';

// Change directory to the repository root
chdir($repo_dir);

function run_command($cmd) {
    global $git;
    $full_cmd = '"' . $git . '" ' . $cmd . ' 2>&1';
    echo "Running: $full_cmd\n";
    
    // Set environment variable to prevent interactive prompt hanging
    putenv("GIT_TERMINAL_PROMPT=0");
    
    $output = [];
    $return_var = -1;
    exec($full_cmd, $output, $return_var);
    
    echo implode("\n", $output) . "\n";
    echo "Exit code: $return_var\n\n";
    return $return_var;
}

echo "=== GIT STATUS ===\n";
run_command("status");

echo "=== GIT ADD ===\n";
run_command("add .");

echo "=== GIT COMMIT ===\n";
// Check if there are changes to commit
$commit_msg = "Update login bg, sidebar theme, adjust role to produksi and db sync";
run_command("commit -m \"" . addslashes($commit_msg) . "\"");

echo "=== GIT PUSH ===\n";
run_command("push origin main");
