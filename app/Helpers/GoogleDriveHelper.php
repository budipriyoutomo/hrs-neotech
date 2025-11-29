<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Str;

class GoogleDriveHelper
{
    /**
     * Generate public Google Drive URL dari file ID/path
     */
    public static function publicUrl(string $filePath): string
    {
        return "https://drive.google.com/uc?id={$filePath}";
    }

    /**
     * Upload file ke Google Drive + buat folder virtual jika perlu
     *
     * @param UploadedFile $file
     * @param string $folder Virtual folder di bawah folderId
     * @param string|null $filename Nama file, default UUID
     * @param string $disk Nama disk Laravel, default 'google'
     * @return string URL publik file
     */
    public static function storeFileToGoogleDrive(UploadedFile $file, string $folder = 'uploads', ?string $filename = null, string $disk = 'google'): string
    {
        $filename = $filename ?? Str::uuid() . '.' . $file->getClientOriginalExtension();
        $fullPath = trim($folder ? $folder . '/' . $filename : $filename, '/');

        $stream = fopen($file->getRealPath(), 'r');

        try {
            // Pastikan folder virtual ada (Flysystem v3 handle otomatis)
            $result = Storage::disk($disk)->writeStream($fullPath, $stream);
            if (!$result) {
                throw new Exception("Tidak bisa menulis file di Google Drive.");
            }
        } catch (Exception $e) {
            if (is_resource($stream)) fclose($stream);
            throw new Exception("Gagal upload file: " . $e->getMessage());
        }

        if (is_resource($stream)) fclose($stream);

        // Kembalikan URL publik
        return self::publicUrl($fullPath);
    }

    /**
     * Cek service account + akses folder Google Drive
     */
    public static function checkServiceAccountAccess(?string $folderId = null): array
    {
        try { 
            $client = new \Google\Client();
            $client->setAuthConfig(storage_path('app/google/laraveldriveintegration-473923-17f82978b1d0.json'));
            $client->addScope(\Google\Service\Drive::DRIVE);

            $driveService = new \Google\Service\Drive($client);

            $params = ['pageSize' => 1];
            if ($folderId) {
                $params['q'] = "'" . $folderId . "' in parents";
            }

            $files = $driveService->files->listFiles($params);

            return [
                'success' => true,
                'message' => 'Service account OK. Folder bisa diakses.',
                'file_count' => count($files->getFiles())
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal akses Google Drive: ' . $e->getMessage()
            ];
        }
    }
}
