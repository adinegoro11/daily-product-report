<?php

namespace App\Http\Services;
use Illuminate\Support\Facades\Storage;

class FileService
{
    public function readInputFile($path)
    {
        return json_decode(Storage::get($path), true);
    }

    public function writeOutputFile($data)
    {
        $path = 'output/laporan_output_'.date('Ymd_His').'.json';
        Storage::put($path, json_encode($data, JSON_PRETTY_PRINT));
        return $path;
    }
}
