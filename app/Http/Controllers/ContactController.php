<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Anti-spam
        if ($request->filled('website')) {
            return $this->respond($request, 'sent');
        }

        // Validasi
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            return redirect(route('home') . '#contact')
                ->withErrors($validator)
                ->withInput();
        }

        // Kirim email
        try {
            Mail::to(config('portfolio.contact_email'))->send(new ContactMessage($validator->validated()));
        } catch (\Throwable $e) {
            Log::error('Contact form gagal: ' . $e->getMessage());

            return $this->respond($request, 'failed', 500);
        }

        return $this->respond($request, 'sent');
    }

    // Balas JSON untuk JavaScript, atau redirect biasa kalau JavaScript mati
    private function respond(Request $request, string $status, int $code = 200)
    {
        if ($request->expectsJson()) {
            return response()->json(['status' => $status], $code);
        }

        return redirect(route('home') . '#contact')->with('status', $status);
    }
}
