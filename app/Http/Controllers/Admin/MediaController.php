<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:5120'],
            'folder' => ['nullable', 'string', 'max:64'],
        ], [
            'file.required' => 'Vui lòng chọn tệp hình ảnh.',
            'file.mimes' => 'Chỉ hỗ trợ ảnh định dạng JPG, PNG, WebP, GIF hoặc SVG.',
            'file.max' => 'Dung lượng ảnh tối đa là 5MB.',
        ]);

        $file = $request->file('file');
        $folder = preg_replace('/[^a-z0-9_-]/i', '', (string) $request->input('folder', 'general')) ?: 'general';
        $ext = strtolower($file->getClientOriginalExtension());
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = $baseName . '-' . Str::random(6) . '.' . $ext;

        $storedPath = $file->storeAs("uploads/{$folder}/" . date('Y/m'), $filename, 'public');

        return response()->json([
            'path' => '/storage/' . $storedPath,
            'url' => asset('storage/' . $storedPath),
        ]);
    }
}

