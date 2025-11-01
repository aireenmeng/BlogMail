<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Mail\NewSubmissionToOwner;
use App\Mail\ReplyToSubmitter;
use Illuminate\Support\Facades\Mail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function create()
    {
        return view('submission.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'school' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        $submission = Submission::create($data);

        // Send Email to the site owner
        $ownerEmail = config('mail.owner') ?? env('SITE_OWNER_EMAIL');
        if ($ownerEmail) {
            Mail::to($ownerEmail)->send(new NewSubmissionToOwner($submission));
        }

        return redirect()->back()->with('success', 'Thanks! Your submission was received.');
    }

    public function index()
    {
        $submissions = Submission::latest()->paginate(10);
        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(Submission $submission)
    {
        return view('admin.submissions.show', compact('submission'));
    }

    // Admin reply: write a message to the submitter and attach a generated QR
    public function reply(Request $request, Submission $submission)
    {
        $data = $request->validate([
            'reply_message' => 'required|string',
        ]);

        // Build QR content (you can customize)
        $qrData = "Name: {$submission->name}\nEmail: {$submission->email}\nSchool: {$submission->school}";
        $png = QrCode::format('png')->size(300)->generate($qrData);

        // Save QR to storage (optional)
        $fileName = 'qrcodes/'.Str::random(12).'.png';
        Storage::disk('public')->put($fileName, $png);
        $submission->qr_path = $fileName;
        $submission->save();

        // Send reply mail to submitter with the QR attached
        Mail::to($submission->email)->send(new ReplyToSubmitter($submission, $data['reply_message'], $png));

        return redirect()->route('admin.submissions.show', $submission)->with('success', 'Reply sent!');
    }

    // Optionally show QR in browser
    public function qr(Submission $submission)
    {
        if ($submission->qr_path && Storage::disk('public')->exists($submission->qr_path)) {
            $content = Storage::disk('public')->get($submission->qr_path);
            return response($content)->header('Content-Type', 'image/png');
        }

        // generate on the fly if not saved
        $qrData = "Name: {$submission->name}\nEmail: {$submission->email}\nSchool: {$submission->school}";
        $png = QrCode::format('png')->size(300)->generate($qrData);
        return response($png)->header('Content-Type', 'image/png');
    }
}