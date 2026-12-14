<?php
// Helpers for validating admin uploads before they touch the database or disk.

// True if the file is a real raster image (png/jpg/gif/bmp...).
function jb_upload_is_image($tmpPath)
{
    if (!is_uploaded_file($tmpPath)) {
        return false;
    }
    return @getimagesize($tmpPath) !== false;
}

// True if the file is an uploaded binary/text blob (e.g. a mesh) that is not
// oversized and does not contain PHP open tags in its leading bytes.
function jb_upload_is_safe_blob($tmpPath, $maxBytes = 20971520)
{
    if (!is_uploaded_file($tmpPath)) {
        return false;
    }
    $size = filesize($tmpPath);
    if ($size === false || $size > $maxBytes) {
        return false;
    }
    $head = (string) file_get_contents($tmpPath, false, null, 0, 65536);
    return stripos($head, '<?php') === false && strpos($head, '<?=') === false;
}
