<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CKEditorUploadController extends Controller
{
    /**
     * Endpoint upload gambar untuk CKEditor SimpleUploadAdapter.
     * Spec: https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/simple-upload-adapter.html
     *
     * Response success: { "url": "https://..." }
     * Response error:   { "error": { "message": "..." } }
     */
    public function upload(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
        ], [
            'upload.required' => 'File gambar tidak ditemukan.',
            'upload.image'    => 'File harus berupa gambar.',
            'upload.mimes'    => 'Format gambar harus JPG, PNG, GIF, atau WEBP.',
            'upload.max'      => 'Ukuran gambar maksimal 5MB.',
        ]);

        try {
            $file = $request->file('upload');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('ckeditor', $filename, 'public');

            return response()->json([
                'url' => asset('storage/' . $path),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => ['message' => 'Gagal mengunggah gambar: ' . $e->getMessage()],
            ], 500);
        }
    }
}
