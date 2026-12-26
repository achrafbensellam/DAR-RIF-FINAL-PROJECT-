<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

final class DatabaseUploads
{
    public function __construct(private readonly bool $private = false) {}

    public function putFile(string $folder, UploadedFile $file): string
    {
        return $this->putFileAs($folder, $file, $file->hashName());
    }

    public function putFileAs(string $folder, UploadedFile $file, string $name): string
    {
        $path = $folder.'/'.$name;
        DB::table('darrif_uploads')->insert([
            'path' => $path,
            'private' => $this->private,
            'contents' => base64_encode($file->getContent()),
        ]);

        return $path;
    }

    public function get(string $path): ?string
    {
        $value = DB::table('darrif_uploads')->where('private', $this->private)
            ->where('path', $path)->value('contents');

        return $value === null ? null : (base64_decode($value, true) ?: null);
    }

    public function delete(string $path): void
    {
        DB::table('darrif_uploads')->where('private', $this->private)->where('path', $path)->delete();
    }
}
