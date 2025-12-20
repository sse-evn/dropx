<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class FileController extends Controller
{
    public function showUploadForm()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:102400', // 100 MB
            'expiration' => 'required|in:1h,24h,7d',
            'max_downloads' => 'nullable|integer|min:1|max:100',
            'password' => 'nullable|string|min:4',
            'email' => 'nullable|email'
        ]);

        $fileModel = new File();
        $fileModel->uuid = Str::random(12);
        $fileModel->filename = $request->file('file')->getClientOriginalName();
        $fileModel->path = $request->file('file')->store('uploads', 'local'); // приват

        switch ($request->expiration) {
            case '1h':
                $fileModel->expires_at = now()->addHour();
                break;
            case '24h':
                $fileModel->expires_at = now()->addDay();
                break;
            case '7d':
                $fileModel->expires_at = now()->addDays(7);
                break;
        }

        if ($request->filled('max_downloads')) {
            $fileModel->max_downloads = (int) $request->max_downloads;
        }

        if ($request->filled('password')) {
            $fileModel->password = bcrypt($request->password);
        }

        if ($request->filled('email')) {
            $fileModel->email = $request->email;
        }

        $fileModel->save();

        if ($fileModel->email) {
            Mail::send('emails.file_ready', ['file' => $fileModel], function ($message) use ($fileModel) {
                $message->to($fileModel->email)
                    ->subject('✅ Ваш файл готов к скачиванию — Dropx')
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });
        }

        return redirect()->route('file.show', $fileModel->uuid);
    }

    public function show(string $uuid)
    {
        $file = File::where('uuid', $uuid)->firstOrFail();

        // Если файл просрочен даем 410
        if ($file->expires_at->isPast()) {
            abort(410);
        }
        $qrCode = QrCode::format('png')->size(250)->generate(url('/f/' . $uuid));
        return view('file.show', compact('file', 'qrCode'));
    }

    public function download(string $uuid, Request $request)
    {
        $file = File::where('uuid', $uuid)->firstOrFail();

        if ($file->expires_at->isPast()) {
            Storage::delete($file->path);
            $file->delete();
            abort(410);
        }

        if ($file->max_downloads && $file->download_count >= $file->max_downloads) {
            return view('file.limit'); 
        }

        if ($file->password && !$request->session()->get('unlocked_' . $uuid)) {
            return view('file.password', compact('uuid'));
        }

        if (!Storage::exists($file->path)) {
            $file->delete(); // удаляем бюитую запись
            abort(404); // Not Found
        }

        //  Увеличиваем счётчик скачиваний
        $file->increment('download_count');


        //  Отдаем файл
        return response()->file(Storage::path($file->path), [
            'Content-Disposition' => 'attachment; filename="' . $file->filename . '"'
        ]);
    }

    public function verifyPassword(string $uuid, Request $request)
    {
        $request->validate(['password' => 'required|string']);
        $file = File::where('uuid', $uuid)->firstOrFail();

        if (Hash::check($request->password, $file->password)) {
            session(['unlocked_' . $uuid => true]);
            return redirect()->route('file.download', $uuid);
        }

        return back()->withErrors(['password' => 'Неверный пароль']);
    }

    public function qrcode(string $uuid)
    {
        $file = File::where('uuid', $uuid)->firstOrFail();

        if ($file->expires_at->isPast()) {
            abort(410);
        }

        return response(
            QrCode::format('png')->size(300)->generate(url('/f/' . $uuid))
        )->header('Content-Type', 'image/png');
    }
}