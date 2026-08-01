<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

Route::get('/api/resolve-slug', function (Illuminate\Http\Request $request) {
    $query = $request->get('query', '');
    if (empty($query)) return response()->json(['slug' => null]);

    try {
        $clean = trim(preg_replace('/\[.*?\]|\(.*?\)|S\d+E\d+.*|season\s*\d+|1080p|720p|bluray|v\d+/i', '', $query));
        $clean = str_replace(['_', '-', '.'], ' ', $clean);

        $gqlQuery = 'query ($search: String) { Media (search: $search, type: ANIME) { title { english romaji } } }';
        $res = Http::withoutVerifying()->timeout(4)->post('https://graphql.anilist.co', [
            'query' => $gqlQuery,
            'variables' => ['search' => $clean]
        ]);

        if ($res->successful() && !empty($res->json()['data']['Media'])) {
            $title = $res->json()['data']['Media']['title']['english'] ?? $res->json()['data']['Media']['title']['romaji'];
            return response()->json(['slug' => Str::slug($title)]);
        }
    } catch (\Exception $e) {}

    return response()->json(['slug' => Str::slug($query)]);
});