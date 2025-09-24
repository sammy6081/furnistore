<?php
class ImageUpload {
    private $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private $maxSize = 2 * 1024 * 1024; // 2MB

    public function upload($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Upload failed.");
        }

        if (!in_array($file['type'], $this->allowedTypes)) {
            throw new Exception("Invalid file type.");
        }

        if ($file['size'] > $this->maxSize) {
            throw new Exception("File too large.");
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        $uploadPath = __DIR__ . '/../../public/uploads/' . $newName;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("File move failed.");
        }

        return $newName;
    }
}
