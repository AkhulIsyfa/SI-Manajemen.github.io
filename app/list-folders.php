<?php
function listFolders($dir, $prefix = '') {
    $folders = scandir($dir);
    foreach ($folders as $folder) {
        if ($folder === '.' || $folder === '..') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $folder;
        echo $prefix . '|-- ' . $folder . "<br>";
        if (is_dir($path)) {
            listFolders($path, $prefix . '&nbsp;&nbsp;&nbsp;');
        }
    }
}

echo "<h3>Struktur Folder Proyek</h3>";
listFolders(__DIR__);
