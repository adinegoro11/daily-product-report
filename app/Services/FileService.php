<?php

namespace App\Services;

use Exception;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use JsonException;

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
            $fileName = 'laporan_output_'.time().'.json';
            $directory = public_path('storage/output');
            if (! File::exists($directory)) {
                File::makeDirectory($directory, 0775, true, true);
            }
            $filePath = $directory.'/'.$fileName;
            File::put($filePath, $json);

            return [
                'filePath' => $filePath,
                'fileName' => $fileName,
            ];
        } catch (JsonException $e) {
            Log::error('[FileService] Gagal encode JSON: '.$e->getMessage());
            throw new Exception('Data tidak dapat diubah ke format JSON.');
        } catch (Exception $e) {
            Log::error('[FileService] Gagal menulis file output: '.$e->getMessage());
            throw new Exception('Terjadi kesalahan saat menulis file output.');
        }
    }

    public function uploadFile(Request $request)
    {
        try {
            $file = $request->file('data_harian');
            $jsonContent = file_get_contents($file->getRealPath());
            $data = json_decode($jsonContent, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'status' => false,
                    'message' => 'File JSON tidak valid.',
                ], 400);
            }

            // Set directory
            $directory = public_path('storage/uploads');
            if (! File::exists($directory)) {
                File::makeDirectory($directory, 0775, true, true);
            }

            // Save file
            $fileName = $file->getClientOriginalName().'_'.time().'.json';
            $file->move($directory, $fileName);
            Log::info("[UPLOAD] Success upload JSON: {$directory}/{$fileName}");
            return [
                'status' => true,
                'file_name' => $fileName,
                'file_path' => url("upload/json/{$fileName}"),
                'data_preview' => $data,
            ];
        } catch (JsonException $e) {
            Log::error('[FileService] Gagal encode JSON: '.$e->getMessage());
            throw new Exception('Data tidak dapat diubah ke format JSON.');
        } catch (Exception $e) {
            Log::error('[FileService] Gagal menulis file output: '.$e->getMessage());
            throw new Exception('Terjadi kesalahan saat menulis file output.');
        }
    }
}
