<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Cms\ContentRevision;
use App\Models\Content\Page;
use App\Models\SiteContent;
use App\Models\SiteContentRevision;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SiteContentController extends Controller
{
    public function index(Request $request)
    {
        $groups = config('content.groups', []);

        $groups = array_merge([
            'dynamic-pages' => [
                'label' => 'Website Pages',
                'icon' => '📄',
                'description' => 'Build and update pages like About Us, Privacy Policy, Terms, or landing pages.',
                'sections' => [],
            ],
        ], $groups);

        $groupKey = $request->get('group', 'dynamic-pages');
        if (!isset($groups[$groupKey])) {
            $groupKey = 'dynamic-pages';
        }

        $group = $groups[$groupKey];
        $sections = (array) ($group['sections'] ?? []);
        $fields = SiteContent::fieldsForGroup($groupKey);

        $values = [];
        $publishedValues = [];
        foreach ($fields as $field) {
            $key = $field['key'];
            $values[$key] = SiteContent::getDraftOrPublishedValue($key, $field['default'] ?? '');
            $publishedValues[$key] = SiteContent::getPublishedValue($key, $field['default'] ?? '');
        }

        $hasDraft = $groupKey !== 'dynamic-pages' && SiteContent::hasDraftChanges($groupKey);
        $draftGroups = [];
        foreach (array_keys($groups) as $gk) {
            $draftGroups[$gk] = $gk !== 'dynamic-pages' && SiteContent::hasDraftChanges($gk);
        }

        $media = Media::orderByDesc('id')->get();
        $revisions = SiteContentRevision::where('group', $groupKey)
            ->orderByDesc('id')
            ->limit(15)
            ->get()
            ->map(function (SiteContentRevision $rev) {
                $changedKeys = json_decode((string) $rev->changed_keys, true) ?: [];
                $rev->changed_keys_array = $changedKeys;
                $rev->changed_labels = array_values(array_unique(array_map(
                    fn ($k) => SiteContent::labelFor((string) $k),
                    $changedKeys
                )));
                $rev->snapshot_array = json_decode((string) $rev->snapshot, true) ?: [];

                return $rev;
            });

        $pages = collect();
        $editingPage = null;
        $editingPageRevisions = collect();
        $creatingPage = false;
        $templates = ['default', 'full_width', 'landing'];

        if ($groupKey === 'dynamic-pages') {
            $pages = Page::withTrashed()->orderBy('title')->get();

            if ($request->filled('page')) {
                $editingPage = Page::withTrashed()->find($request->get('page'));
                if ($editingPage) {
                    $editingPageRevisions = ContentRevision::where('revisionable_type', $editingPage->getMorphClass())
                        ->where('revisionable_id', $editingPage->id)
                        ->with('editor')
                        ->latest()
                        ->limit(10)
                        ->get();
                }
            }

            $creatingPage = $request->boolean('new');
        }

        $linkOptions = $this->buildLinkOptions();

        return view('admin.content.site-content.index', compact(
            'groups',
            'groupKey',
            'group',
            'sections',
            'values',
            'publishedValues',
            'hasDraft',
            'draftGroups',
            'media',
            'revisions',
            'pages',
            'editingPage',
            'editingPageRevisions',
            'creatingPage',
            'templates',
            'linkOptions'
        ));
    }

    public function update(Request $request)
    {
        $groups = config('content.groups', []);
        $groupKey = $request->input('group');
        abort_unless(isset($groups[$groupKey]), 404);

        $action = $request->input('action', 'publish'); // 'draft' or 'publish'
        $isDraft = $action === 'draft';

        $fields = SiteContent::fieldsForGroup($groupKey);
        $inputValues = (array) $request->input('content', []);
        $uploads = (array) $request->file('upload', []);

        // Snapshot current PUBLISHED values before publishing.
        $snapshot = [];
        foreach ($fields as $field) {
            $snapshot[$field['key']] = SiteContent::getPublishedValue($field['key']);
        }

        $changed = [];

        foreach ($fields as $field) {
            $key = $field['key'];
            $type = $field['type'] ?? 'text';
            $nameKey = str_replace('.', '__', $key);
            $oldValue = SiteContent::getPublishedValue($key, $field['default'] ?? '');

            if ($type === 'image') {
                $file = $uploads[$nameKey] ?? null;
                if ($file && $file->isValid()) {
                    Validator::make(
                        ['file' => $file],
                        ['file' => 'image|mimes:jpeg,png,jpg,webp,gif|max:4096']
                    )->validate();

                    $path = $file->store('media', 'public');
                    $dimensions = @getimagesize($file->getRealPath());

                    Media::create([
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'disk' => 'public',
                        'mime' => $file->getMimeType(),
                        'size' => $file->getSize() ?: 0,
                        'width' => $dimensions[0] ?? null,
                        'height' => $dimensions[1] ?? null,
                        'folder' => 'content',
                        'created_by' => auth()->id(),
                    ]);

                    $newValue = $path;
                } elseif (array_key_exists($nameKey, $inputValues)) {
                    $newValue = (string) ($inputValues[$nameKey] ?? '');
                } else {
                    continue;
                }
            } elseif ($type === 'boolean') {
                if (!array_key_exists($nameKey, $inputValues)) {
                    continue;
                }
                $newValue = !empty($inputValues[$nameKey]) ? '1' : '0';
            } else {
                if (!array_key_exists($nameKey, $inputValues)) {
                    continue;
                }
                $newValue = (string) ($inputValues[$nameKey] ?? '');
            }

            if ((string) $newValue !== (string) $oldValue) {
                $changed[] = $key;
            }

            if ($isDraft) {
                if ((string) $newValue === (string) $oldValue) {
                    SiteContent::where('key', SiteContent::DRAFT_PREFIX . $key)->delete();
                } else {
                    SiteContent::setDraft($key, $newValue);
                }
            } else {
                SiteContent::setValue($key, $newValue);
                SiteContent::where('key', SiteContent::DRAFT_PREFIX . $key)->delete();
            }
        }

        SiteContent::flush();

        if (!$isDraft) {
            SiteContentRevision::create([
                'group' => $groupKey,
                'snapshot' => json_encode($snapshot),
                'changed_keys' => json_encode($changed),
                'changed_by' => auth()->id(),
            ]);

            Cache::forget('frontend_home_catalog');
        }

        $message = $isDraft
            ? 'Draft saved privately. Click "Publish Live" when you are ready for visitors to see it.'
            : (count($changed) > 0
                ? 'Published live! Updated ' . count($changed) . ' field(s).'
                : 'Published live (no changes detected).');

        return redirect()
            ->route('admin.content.site.index', ['group' => $groupKey])
            ->with('success', $message);
    }

    public function discardDraft(Request $request)
    {
        $groupKey = $request->input('group');
        abort_unless(isset(config('content.groups', [])[$groupKey]), 404);

        SiteContent::discardDrafts($groupKey);

        return redirect()
            ->route('admin.content.site.index', ['group' => $groupKey])
            ->with('success', 'Unpublished draft discarded. Showing live content.');
    }

    public function restore(SiteContentRevision $revision)
    {
        $snapshot = json_decode((string) $revision->snapshot, true) ?: [];

        foreach ($snapshot as $key => $value) {
            SiteContent::setValue($key, $value);
            SiteContent::where('key', SiteContent::DRAFT_PREFIX . $key)->delete();
        }

        SiteContent::flush();
        Cache::forget('frontend_home_catalog');

        return redirect()
            ->route('admin.content.site.index', ['group' => $revision->group])
            ->with('success', 'Previous content restored and published.');
    }

    /**
     * Friendly link options for URL pickers in both Site Editor and Page Builder.
     *
     * @return array<int, array{group: string, label: string, url: string}>
     */
    public static function buildLinkOptions(): array
    {
        $options = [
            ['group' => 'Main Pages', 'label' => 'Homepage', 'url' => '/'],
            ['group' => 'Main Pages', 'label' => 'Packages Listing', 'url' => '/packages'],
            ['group' => 'Main Pages', 'label' => 'Destinations Listing', 'url' => '/destinations'],
            ['group' => 'Main Pages', 'label' => 'Hotels', 'url' => '/hotels'],
            ['group' => 'Main Pages', 'label' => 'Transport Options', 'url' => '/transports'],
            ['group' => 'Main Pages', 'label' => 'Gear Rentals', 'url' => '/rentals'],
            ['group' => 'Main Pages', 'label' => 'Tour Guides', 'url' => '/guides'],
            ['group' => 'Main Pages', 'label' => 'Travel Blog', 'url' => '/blog'],
            ['group' => 'Main Pages', 'label' => 'Photo Gallery', 'url' => '/photos'],
            ['group' => 'Main Pages', 'label' => 'FAQs', 'url' => '/faqs'],
            ['group' => 'Main Pages', 'label' => 'Travel Cost Calculator', 'url' => '/travel-calculator'],
            ['group' => 'Main Pages', 'label' => 'Contact Us', 'url' => '/contact'],
            ['group' => 'Main Pages', 'label' => 'Booking Checkout', 'url' => '/booking/checkout'],
            ['group' => 'Main Pages', 'label' => 'Booking Status Check', 'url' => '/booking/status'],
            ['group' => 'Main Pages', 'label' => 'Privacy Policy', 'url' => '/privacy-policy'],
            ['group' => 'Main Pages', 'label' => 'Terms & Conditions', 'url' => '/terms-conditions'],
        ];

        try {
            Page::active()->orderBy('title')->get(['title', 'slug'])->each(function ($p) use (&$options) {
                $options[] = ['group' => 'Custom Pages', 'label' => $p->title, 'url' => '/page/' . $p->slug];
            });
            Destination::active()->orderBy('name')->limit(20)->get(['name', 'slug'])->each(function ($d) use (&$options) {
                $options[] = ['group' => 'Destinations', 'label' => $d->name, 'url' => '/destinations/' . $d->slug];
            });
            Package::active()->orderBy('name')->limit(20)->get(['name', 'slug'])->each(function ($pkg) use (&$options) {
                $options[] = ['group' => 'Packages', 'label' => $pkg->name, 'url' => '/packages/' . $pkg->slug];
            });
        } catch (\Throwable $e) {
            // Safe fallback if tables aren't ready.
        }

        return $options;
    }
}
