<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $subscribers = NewsletterSubscriber::orderByDesc('created_at')->paginate(30);
        $activeCount = NewsletterSubscriber::subscribed()->count();

        return view('admin.cms.newsletter.index', compact('subscribers', 'activeCount'));
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Name', 'Status', 'Source', 'Subscribed At']);

            NewsletterSubscriber::orderBy('id')->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    $name = (string) ($row->name ?? '');
                    if ($name !== '' && in_array($name[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                        $name = "'" . $name;
                    }
                    fputcsv($handle, [
                        $row->email,
                        $name,
                        $row->status,
                        $row->source,
                        optional($row->subscribed_at)->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, 'newsletter_subscribers_' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
