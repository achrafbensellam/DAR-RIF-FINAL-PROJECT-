<?php

namespace App\Http\Controllers;

use App\Services\DatabaseUploads;
use Illuminate\Http\Response;

class PublicUploadController extends Controller
{
    public function __invoke(string $path): Response
    {
        abort_unless(config('filesystems.database_uploads'), 404);
        $bytes = (new DatabaseUploads)->get($path);
        abort_if($bytes === null, 404);
        $type = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        abort_unless(in_array($type, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response($bytes, 200, [
            'Content-Type' => $type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
