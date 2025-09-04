<?php
namespace Lexten\Service;

class FileService {
    public function __construct(){}

    public function writeFile(string $path, string $content): void {
        $file = fopen($path, "w");

        if (fwrite($file, $content) === FALSE) {
            throw new \Exception("Nepodařilo se uložit soubor.");
        }

        fclose($file);
    }

    /**
     * Upload image
     * 
     * @param string $path: without file name
     * @param string $tmpPath: file path
     * 
     * @return string full path to file
     * @throws Exception: File is not image or upload failed
     */
    public function uploadImage(array $file): string 
    {
        $generatedName = rand(0, 99999999) . '_' . basename($file['name']);
        $newPath = './asset/uploads/' . $generatedName;
        
        // Create directory if not exist
        if (!file_exists('./asset/uploads')) {
            mkdir('./asset/uploads', 0777, true);
        }

        // Check if file is image
        $fileType = exif_imagetype($file['tmp_name']);
        if ($fileType !== IMAGETYPE_JPEG && $fileType !== IMAGETYPE_PNG && $fileType !== IMAGETYPE_GIF) {
            throw new \Exception("Soubor není obrázek.");
        }

        if (!move_uploaded_file($file['tmp_name'], $newPath)) {
            throw new \Exception("Nepodařilo se uložit soubor.");
        }

        return PUBLIC_URL . '/asset/uploads/' . $generatedName;
    }

    public function deleteImage(string $path): void
    {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Check file extension
        if (!in_array($ext, $allowed, true)) {
            return;
        }

        // Available to delete only files in uploads directory
        $realPath = realpath($path);
        $dirName = basename(dirname($realPath));
        if ($dirName !== 'uploads') {
            return;
        }

        if (is_file($path)) {
            unlink($path);
        }
    }
}