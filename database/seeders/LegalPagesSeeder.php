<?php

namespace Database\Seeders;

use App\Models\Content\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates editable CMS records for the legal pages if they do not already
 * exist. Existing pages (and their edits) are never overwritten.
 */
class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::whereIn('role', ['super_admin', 'admin'])->value('id') ?? User::min('id');

        if (!$userId) {
            $this->command?->warn('No admin user found. Create an admin account, then run this seeder again.');

            return;
        }

        foreach (['privacy', 'terms'] as $key) {
            $config = config('legal.' . $key);
            $slug = $key === 'privacy' ? 'privacy-policy' : 'terms-conditions';

            Page::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $config['name'],
                    'title' => $config['title'],
                    'sections' => [
                        ['type' => 'text', 'title' => '', 'content' => $config['content']],
                    ],
                    'seo' => $config['seo'],
                    'template' => 'default',
                    'is_active' => true,
                    'created_by' => $userId,
                ]
            );
        }

        $this->command?->info('Legal pages are ready (existing pages were left untouched).');
    }
}
