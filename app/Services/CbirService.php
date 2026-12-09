<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CbirService
{
    public function extractUploadedFile(UploadedFile $file): array
    {
        return $this->requestFeatures(file_get_contents($file->getRealPath()), $file->getClientOriginalName());
    }

    public function extractFile(string $path, ?string $name = null): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        return $this->requestFeatures(file_get_contents($path), $name ?? basename($path));
    }

    private function requestFeatures(string|false $contents, string $name): array
    {
        if ($contents === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        try {
            $response = Http::timeout(20)
                ->attach('image', $contents, $name)
                ->post(rtrim(config('services.cbir.url'), '/').'/extract');
        } catch (\Throwable $exception) {
            throw new RuntimeException('Server Python tidak dapat dihubungi.', previous: $exception);
        }

        if (! $response->successful()) {
            throw new RuntimeException($response->json('message') ?? 'Gagal mengekstrak fitur gambar.');
        }

        $features = $response->json('features');
        if (! is_array($features) || count($features) !== 512) {
            throw new RuntimeException('API mengembalikan fitur yang tidak berjumlah 512.');
        }

        return array_map(static fn ($value) => (float) $value, $features);
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        if (count($a) !== count($b) || count($a) === 0) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;
        foreach ($a as $index => $value) {
            $left = (float) $value;
            $right = (float) $b[$index];
            $dot += $left * $right;
            $normA += $left * $left;
            $normB += $right * $right;
        }

        $denominator = sqrt($normA) * sqrt($normB);
        return $denominator > 0 ? max(0.0, min(1.0, $dot / $denominator)) : 0.0;
    }

    public function similarityLabel(float $score): string
    {
        return match (true) {
            $score >= 0.95 => 'Hampir identik',
            $score >= 0.80 => 'Sangat mirip',
            $score >= 0.50 => 'Cukup mirip',
            default => 'Kurang mirip',
        };
    }
}
