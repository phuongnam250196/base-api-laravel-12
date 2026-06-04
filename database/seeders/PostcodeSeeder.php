<?php

namespace Database\Seeders;

use App\Models\Postcode;
use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use ZipArchive;

class PostcodeSeeder extends Seeder
{
    private const DOWNLOAD_URL = 'https://www.post.japanpost.jp/zipcode/dl/kogaki/zip/ken_all.zip';
    private const BATCH_SIZE = 2000;

    public function run(): void
    {
        ini_set('memory_limit', '512M');
        DB::disableQueryLog();

        $zipFile = storage_path('app/ken_all.zip');
        $extractPath = storage_path('app/postcodes');

        try {
            $this->download($zipFile);
            $this->extract($zipFile, $extractPath);
            $this->import($this->findCsv($extractPath));
        } finally {
            file_exists($zipFile) && unlink($zipFile);
            $this->recursiveRmdir($extractPath);
        }
    }

    private function download(string $zipFile): void
    {
        $this->command->info('Downloading zip file...');
        $response = Http::get(self::DOWNLOAD_URL);

        throw_if($response->failed(), \RuntimeException::class, 'Failed to download file.');

        file_put_contents($zipFile, $response->body());
    }

    private function extract(string $zipFile, string $extractPath): void
    {
        $this->command->info('Extracting zip file...');
        is_dir($extractPath) || mkdir($extractPath, 0755, true);

        if (class_exists(ZipArchive::class)) {
            $zip = new ZipArchive;
            throw_if($zip->open($zipFile) !== true, \RuntimeException::class, 'Failed to open zip file.');
            $zip->extractTo($extractPath);
            $zip->close();
            return;
        }

        $this->command->info('ZipArchive not found, trying PowerShell...');
        $cmd = sprintf(
            'powershell -command "Expand-Archive -Path \'%s\' -DestinationPath \'%s\' -Force"',
            str_replace('/', '\\', $zipFile),
            str_replace('/', '\\', $extractPath),
        );
        exec($cmd, output: $_, result_code: $code);

        throw_if($code !== 0, \RuntimeException::class, 'Failed to extract zip file using PowerShell.');
    }

    private function findCsv(string $extractPath): string
    {
        $csv = $extractPath . '/KEN_ALL.CSV';
        if (!file_exists($csv)) {
            $csv = glob($extractPath . '/*.CSV')[0] ?? null;
        }

        throw_if(!$csv, \RuntimeException::class, 'CSV file not found.');

        return $csv;
    }

    private function import(string $csvFile): void
    {
        $this->command->info('Importing data...');

        Postcode::truncate();

        $handle = fopen($csvFile, 'r');
        $batch = [];
        $count = 0;

        while (($line = fgets($handle)) !== false) {
            $row = str_getcsv(mb_convert_encoding($line, 'UTF-8', 'SJIS-win'));

            $batch[] = [
                'post_code' => $row[2],
                'prefecture' => $row[6],
                'city' => $row[7],
                'address_number' => $row[8],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) >= self::BATCH_SIZE) {
                Postcode::insert($batch);
                $count += self::BATCH_SIZE;
                $batch = [];
            }
        }

        if ($batch) {
            Postcode::insert($batch);
            $count += count($batch);
        }

        fclose($handle);

        $this->command->info("Import completed. Total: {$count} rows.");
    }

    private function recursiveRmdir(string $dir): void
    {
        if (!is_dir($dir))
            return;

        foreach (scandir($dir) as $item) {
            if ($item === '.' || $item === '..')
                continue;

            $path = $dir . DIRECTORY_SEPARATOR . $item;
            is_dir($path) && !is_link($path)
                ? $this->recursiveRmdir($path)
                : unlink($path);
        }

        rmdir($dir);
    }
}
