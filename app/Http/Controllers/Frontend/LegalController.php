<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\Page;

class LegalController extends Controller
{
    public function privacy()
    {
        return $this->render('privacy-policy', 'privacy');
    }

    public function terms()
    {
        return $this->render('terms-conditions', 'terms');
    }

    /**
     * Prefer a CMS-managed page; fall back to the editable default content.
     */
    protected function render(string $slug, string $configKey)
    {
        $page = Page::where('slug', $slug)->active()->first();

        if (!$page) {
            $config = config('legal.' . $configKey);

            $page = new Page([
                'name' => $config['name'],
                'title' => $config['title'],
                'slug' => $slug,
                'sections' => [
                    ['type' => 'text', 'title' => '', 'content' => $config['content']],
                ],
                'seo' => $config['seo'],
                'is_active' => true,
            ]);
        }

        return view('frontend.pages.show', compact('page'));
    }
}
