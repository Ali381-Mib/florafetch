<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixPlantImages extends Command
{
    protected $signature = 'fix:images';
    protected $description = 'Update plant image URLs so full photos show instead of cropped ones';

    public function handle()
    {
        $plants = DB::table('plants')->get(['id', 'image']);

        foreach ($plants as $plant) {
            if (!$plant->image) {
                continue;
            }

            $new = str_replace('&h=450&fit=crop', '', $plant->image);
            $new = str_replace('w=600', 'w=700', $new);

            if ($new !== $plant->image) {
                DB::table('plants')->where('id', $plant->id)->update(['image' => $new]);
                $this->info("Updated plant #{$plant->id}");
            }
        }

        $this->info('Done! All plant images updated.');
    }
}