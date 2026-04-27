<?php
/**
 * Run this ONCE via browser: https://yourdomain.com/link-storage.php
 * DELETE this file immediately after running it.
 */

$target = __DIR__ . '/../storage/app/public';
$link   = __DIR__ . '/storage';

if (is_link($link)) {
    echo '✅ Symlink already exists: ' . $link . ' → ' . readlink($link);
} elseif (file_exists($link) && !is_link($link)) {
    echo '⚠️ A real directory already exists at ' . $link . '. Remove it manually via cPanel File Manager first.';
} else {
    if (@symlink($target, $link)) {
        echo '✅ Symlink created successfully!<br>';
        echo 'Link: ' . $link . '<br>';
        echo 'Target: ' . $target . '<br><br>';
        echo '<strong style="color:red">⚠️ DELETE this file (link-storage.php) immediately!</strong>';
    } else {
        // Fallback: physically copy files if symlink() is disabled on host
        echo '⚠️ symlink() not supported. Copying files instead...<br>';
        if (!is_dir($link)) mkdir($link, 0755, true);
        $copied = 0;
        $iter = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($target, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iter as $item) {
            $dest = $link . DIRECTORY_SEPARATOR . $iter->getSubPathname();
            if ($item->isDir()) {
                if (!is_dir($dest)) mkdir($dest, 0755, true);
            } else {
                copy($item->getRealPath(), $dest);
                $copied++;
            }
        }
        echo "✅ Copied {$copied} file(s) to public/storage.<br><br>";
        echo '<strong style="color:red">⚠️ DELETE this file (link-storage.php) immediately!</strong>';
    }
}
