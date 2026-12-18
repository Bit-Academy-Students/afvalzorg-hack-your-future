<?php
// Dit bestand bevat hulpfuncties voor het uploaden en verwijderen van locatie-afbeeldingen.

function saveLocationImage(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('De afbeelding kon niet worden geüpload.');
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('De afbeelding mag maximaal 5 MB zijn.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mimeType])) {
        throw new RuntimeException('Gebruik alleen een JPG, PNG of WebP afbeelding.');
    }

    $uploadDirectory = dirname(__DIR__) . '/uploads/location-images';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('De uploadmap kon niet worden aangemaakt.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    $destination = $uploadDirectory . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('De afbeelding kon niet worden opgeslagen.');
    }

    return '../uploads/location-images/' . $filename;
}

function deleteLocationImage(?string $imageUrl): void
{
    if (!$imageUrl || !str_starts_with($imageUrl, '../uploads/location-images/')) {
        return;
    }

    $filename = basename($imageUrl);
    $path = dirname(__DIR__) . '/uploads/location-images/' . $filename;

    if (is_file($path)) {
        unlink($path);
    }
}
