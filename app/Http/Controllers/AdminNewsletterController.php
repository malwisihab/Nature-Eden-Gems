<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;

class AdminNewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(30);
        $allEmails = NewsletterSubscriber::latest()->pluck('email')->implode(', ');

        return view('admin.newsletter.index', compact('subscribers', 'allEmails'));
    }

    public function export()
    {
        $filename = 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Tanggal Daftar']);

            NewsletterSubscriber::latest()
                ->select(['email', 'created_at'])
                ->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            $row->email,
                            $row->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy($id)
    {
        NewsletterSubscriber::findOrFail($id)->delete();

        return back()->with('success', 'Subscriber berhasil dihapus.');
    }
}