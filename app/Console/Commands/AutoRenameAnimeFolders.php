<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AutoRenameAnimeFolders extends Command
{
    /**
     * Nama command yang bakal dipanggil di terminal
     */
    protected $signature = 'anime:fix-folders';

    /**
     * Deskripsi command
     */
    protected $description = 'Otomatis nge-scan dan ngerename folder anime di HDD sesuai slug resmi AniList';

    public function handle()
    {
        $basePath = env('ANIME_STORAGE_PATH', 'E:/FolderAnime');

        if (!File::exists($basePath)) {
            $this->error("Directory HDD tidak ditemukan di: {$basePath}");
            return 1;
        }

        $folders = File::directories($basePath);
        $this->info("Ditemukan " . count($folders) . " folder di HDD. Mulai proses sinkronisasi...\n");

        foreach ($folders as $folder) {
            $currentName = basename($folder);
            
            // Abaikan kalau folder udah punya format yang benar/bersih
            $this->line("--------------------------------------------------");
            $this->info("Scanning folder: {$currentName}");

            // Bersihin pencarian awal dari simbol aneh / season berlebih
            $cleanSearch = trim(preg_replace('/\[.*?\]|\(.*?\)|S\d+E\d+.*|season\s*\d+/i', '', $currentName));
            $cleanSearch = str_replace(['_', '-'], ' ', $cleanSearch);

            // Fetch ke AniList API
            $gqlQuery = '
            query ($search: String) {
              Media (search: $search, type: ANIME) {
                title { english romaji }
                seasonYear
                season
              }
            }';

            try {
                $res = Http::withoutVerifying()->timeout(5)->post('https://graphql.anilist.co', [
                    'query' => $gqlQuery,
                    'variables' => ['search' => $cleanSearch]
                ]);

                if ($res->successful() && !empty($res->json()['data']['Media'])) {
                    $m = $res->json()['data']['Media'];
                    $officialTitle = $m['title']['english'] ?? $m['title']['romaji'];

                    // Deteksi Season dari nama folder lama kalau ada
                    $seasonSuffix = '';
                    if (preg_match('/season\s*(\d+)|s0?(\d+)/i', $currentName, $matches)) {
                        $sNum = $matches[1] ?: $matches[2];
                        $seasonSuffix = " Season {$sNum}";
                    }

                    // Format Nama Baru yang Standar
                    $newFolderName = Str::title($officialTitle) . $seasonSuffix;
                    $newFolderName = trim(preg_replace('/[\\\\\/:\*\?"<>\|]/', '', $newFolderName)); // Hapus karakter terlarang Windows

                    $newFolderPath = $basePath . '/' . $newFolderName;

                    if ($folder !== $newFolderPath) {
                        if (!File::exists($newFolderPath)) {
                            // RENAME FOLDER DI HDD
                            File::move($folder, $newFolderPath);
                            $this->warn("SUCCESS RENAME:");
                            $this->line("  Dari : {$currentName}");
                            $this->info("  Jadi : {$newFolderName}");
                        } else {
                            $this->error("Gagal Rename: Folder '{$newFolderName}' udah ada!");
                        }
                    } else {
                        $this->question("Folder udah sesuai format standar.");
                    }
                } else {
                    $this->error("Gagal nemu match di AniList untuk: {$cleanSearch}");
                }
            } catch (\Exception $e) {
                $this->error("Error API: " . $e->getMessage());
            }

            // Beri jeda dikit biar gak kaget API-nya
            usleep(300000); 
        }

        $this->info("\n==================================================");
        $this->info("PROSES AUTO-RENAME SELESAI! Bersihin cache sekarang.");
        return 0;
    }
}