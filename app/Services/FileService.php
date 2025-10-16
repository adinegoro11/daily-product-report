<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use JsonException;
use Exception;
use File;

class FileService
{
    public function readInputFile($path)
    {
        return json_decode(Storage::get($path), true);
    }

    public function writeOutputFile($data)
    {
        try {
            $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $fileName = "laporan_output_".time().".json";
            $directory = public_path('storage/output');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0775, true, true);
            }
            $filePath = $directory . '/' . $fileName;
            File::put($filePath, $json);
            return [
                'filePath' => $filePath, 
                'fileName' => $fileName,
            ];
        } catch (JsonException $e) {
            Log::error('[FileService] Gagal encode JSON: ' . $e->getMessage());
            throw new Exception("Data tidak dapat diubah ke format JSON.");
        } catch (Exception $e) {
            Log::error('[FileService] Gagal menulis file output: ' . $e->getMessage());
            throw new Exception("Terjadi kesalahan saat menulis file output.");
        }
    }
}
