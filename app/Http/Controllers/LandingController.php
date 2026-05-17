<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|min:10',
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 10 karakter.',
        ]);

        // Save to DB
        ContactMessage::create($request->only(['name', 'email', 'phone', 'subject', 'message']));

        // Send email via PHPMailer
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.hostinger.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'noreply@arifsiddikm.com';
            $mail->Password   = 'SatuDua345!!';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('noreply@arifsiddikm.com', 'CRMKita');
            $mail->addAddress(env('ADMIN_EMAIL', 'arifsiddikmuharam@gmail.com'), 'Admin CRMKita');
            $mail->addReplyTo($request->email, $request->name);

            $mail->isHTML(true);
            $mail->Subject = '[CRMKita] Pesan Kontak: ' . ($request->subject ?: 'Tidak ada subjek');
            $mail->Body    = $this->buildContactEmailHtml($request);

            $mail->send();
        } catch (Exception $e) {
            // Log error tapi tetap return success ke user
            \Log::error('PHPMailer Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Pesan Anda telah terkirim! Kami akan segera menghubungi Anda.');
    }

    private function buildContactEmailHtml(Request $request): string
    {
        return '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #f8fafc; padding: 20px;">
            <div style="background: #1e3a5f; padding: 30px; border-radius: 12px 12px 0 0; text-align: center;">
                <h1 style="color: white; margin: 0; font-size: 24px;">📩 Pesan Baru - CRMKita</h1>
            </div>
            <div style="background: white; padding: 30px; border-radius: 0 0 12px 12px; border: 1px solid #e2e8f0;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr><td style="padding: 8px 0; color: #64748b; font-weight: bold; width: 100px;">Nama</td><td style="padding: 8px 0;">: ' . htmlspecialchars($request->name) . '</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-weight: bold;">Email</td><td style="padding: 8px 0;">: <a href="mailto:' . htmlspecialchars($request->email) . '">' . htmlspecialchars($request->email) . '</a></td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-weight: bold;">Telepon</td><td style="padding: 8px 0;">: ' . htmlspecialchars($request->phone ?: '-') . '</td></tr>
                    <tr><td style="padding: 8px 0; color: #64748b; font-weight: bold;">Subjek</td><td style="padding: 8px 0;">: ' . htmlspecialchars($request->subject ?: '-') . '</td></tr>
                </table>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <h3 style="color: #1e3a5f; margin: 0 0 10px;">Pesan:</h3>
                <p style="background: #f8fafc; padding: 15px; border-radius: 8px; color: #374151; line-height: 1.6;">' . nl2br(htmlspecialchars($request->message)) . '</p>
                <p style="color: #94a3b8; font-size: 12px; margin-top: 20px;">Dikirim pada: ' . now()->format('d F Y, H:i') . ' WIB</p>
            </div>
        </div>';
    }
}
