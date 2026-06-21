<?php
// rename_views.php
// Script untuk mengganti nama folder layouts & error agar muncul di paling atas (menggunakan prefiks '_')

$baseDir = __DIR__ . '/app/';

// 1. Ganti nama folder layouts -> _layouts
$oldLayouts = $baseDir . 'Views/layouts';
$newLayouts = $baseDir . 'Views/_layouts';

if (is_dir($oldLayouts)) {
    if (rename($oldLayouts, $newLayouts)) {
        echo "Sukses: Rename folder 'layouts' menjadi '_layouts'\n";
    } else {
        echo "Gagal: Gagal me-rename folder 'layouts'\n";
    }
} else {
    echo "Info: Folder 'layouts' tidak ditemukan atau sudah diganti nama.\n";
}

// 2. Ganti nama folder error -> _error
$oldError = $baseDir . 'Views/error';
$newError = $baseDir . 'Views/_error';

if (is_dir($oldError)) {
    if (rename($oldError, $newError)) {
        echo "Sukses: Rename folder 'error' menjadi '_error'\n";
    } else {
        echo "Gagal: Gagal me-rename folder 'error'\n";
    }
} else {
    echo "Info: Folder 'error' tidak ditemukan atau sudah diganti nama.\n";
}

// 3. Update referensi di dalam file Config/Exceptions.php
$exceptionsFile = $baseDir . 'Config/Exceptions.php';
if (file_exists($exceptionsFile)) {
    $content = file_get_contents($exceptionsFile);
    if (strpos($content, "APPPATH . 'Views/error'") !== false) {
        $content = str_replace("APPPATH . 'Views/error'", "APPPATH . 'Views/_error'", $content);
        file_put_contents($exceptionsFile, $content);
        echo "Sukses: Update referensi error path di Config/Exceptions.php\n";
    } else {
        echo "Info: Referensi error path di Config/Exceptions.php sudah terupdate atau tidak ditemukan.\n";
    }
}

// 4. Update referensi di semua view PHP
function updateViews($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $filePath = $file->getPathname();
            $content = file_get_contents($filePath);
            $changed = false;

            // Cari extend('layouts/main') atau extend("layouts/main") atau extend('layouts/...
            if (strpos($content, "extend('layouts/") !== false) {
                $content = str_replace("extend('layouts/", "extend('_layouts/", $content);
                $changed = true;
            }
            if (strpos($content, 'extend("layouts/') !== false) {
                $content = str_replace('extend("layouts/', 'extend("_layouts/', $content);
                $changed = true;
            }

            if ($changed) {
                file_put_contents($filePath, $content);
                echo "Sukses: Update referensi layouts di " . basename($filePath) . "\n";
            }
        }
    }
}

updateViews($baseDir . 'Views');
echo "Selesai!\n";
?>
