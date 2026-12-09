<?php

namespace Database\Seeders;

use App\Models\Image;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/dataset.json')), true, flags: JSON_THROW_ON_ERROR);
        $features = json_decode(file_get_contents(database_path('seeders/features.json')), true, flags: JSON_THROW_ON_ERROR);
        $featureByFile = collect($features)->keyBy('file')->map(fn ($row) => $row['features']);

        foreach ($items as $item) {
            $source = base_path('python-cbir/dataset/'.$item['file']);
            $destination = storage_path('app/public/images/'.$item['file']);
            if (is_file($source) && ! is_file($destination)) {
                if (! is_dir(dirname($destination))) {
                    mkdir(dirname($destination), 0777, true);
                }
                copy($source, $destination);
            }

            Image::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'image_path' => 'images/'.$item['file'],
                    'features' => $featureByFile[$item['file']] ?? null,
                ]
            );
        }
    }
}
