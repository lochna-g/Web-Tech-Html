<?php
/* Small helpers for the JSON "database" files in /data (users.json, orders.json, wishlists.json, ...).
   Shared by everyone: use modifyJsonFile() for every write so two requests never overwrite each other. */

const DATA_DIR = __DIR__ . '/../data';

function dataPath(string $name): string
{
    return DATA_DIR . '/' . $name;
}

/* Reads a JSON file (shared lock). Returns $default if the file is missing or invalid. */
function readJsonFile(string $name, array $default = []): array
{
    $path = dataPath($name);
    if (!is_readable($path)) {
        return $default;
    }
    $fh = fopen($path, 'rb');
    if (!$fh) {
        return $default;
    }
    flock($fh, LOCK_SH);
    $raw = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    $data = json_decode((string)$raw, true);
    return is_array($data) ? $data : $default;
}

/* Read - change - write under an exclusive lock.
   $change receives the current data (array) and must return the new data.
   Returns the new data, or null if the file could not be written. */
function modifyJsonFile(string $name, callable $change, array $default = []): ?array
{
    $fh = fopen(dataPath($name), 'c+b');
    if (!$fh) {
        return null;
    }
    if (!flock($fh, LOCK_EX)) {
        fclose($fh);
        return null;
    }
    $data = json_decode((string)stream_get_contents($fh), true);
    if (!is_array($data)) {
        $data = $default;
    }
    $new = $change($data);
    rewind($fh);
    ftruncate($fh, 0);
    $ok = fwrite($fh, json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false;
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    return $ok ? $new : null;
}
