<?php
header('Content-Type: text/plain');

$git = '"C:\\Program Files\\Git\\cmd\\git.exe"';
$project_root = dirname(__DIR__);

function run_git($cmd) {
    global $git, $project_root;
    return shell_exec("cd /d \"$project_root\" && $git $cmd 2>&1");
}

echo "Initializing Git repository...\n";
echo run_git("init") . "\n";

echo "Checking remote origin...\n";
$remote_check = run_git("remote -v");
if (strpos($remote_check, 'Project_cvsouvenir.git') === false) {
    echo "Setting remote origin to https://github.com/triantoro165-ai/Project_cvsouvenir.git...\n";
    run_git("remote remove origin");
    echo run_git("remote add origin https://github.com/triantoro165-ai/Project_cvsouvenir.git") . "\n";
} else {
    echo "Remote origin already set correctly.\n";
}

echo "Staging files (git add .)...\n";
echo run_git("add .") . "\n";

echo "Committing files...\n";
echo run_git("commit -m \"Initial commit of inventory system with dashboard enhancements\"") . "\n";

echo "Renaming branch to main...\n";
echo run_git("branch -M main") . "\n";

echo "Pushing to GitHub (git push -u origin main)...\n";
// Setting GIT_TERMINAL_PROMPT=0 to prevent git from waiting indefinitely for terminal input
putenv('GIT_TERMINAL_PROMPT=0');
echo run_git("push -u origin main") . "\n";
