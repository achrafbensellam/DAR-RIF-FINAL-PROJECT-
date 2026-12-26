<?php

use App\Services\DatabaseUploads;
use Illuminate\Http\UploadedFile;

it('serves public photos and keeps owner documents private', function () {
    config(['filesystems.database_uploads' => true]);
    $public = new DatabaseUploads;
    $private = new DatabaseUploads(true);
    $image = UploadedFile::fake()->createWithContent('photo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
    $photo = $public->putFile('avatars/1', $image);
    $proof = $private->putFile('proofs/1', $image);

    $this->get('/storage/'.$photo)->assertOk()->assertHeader('Content-Type', 'image/png')->assertContent($image->getContent());
    expect($this->get('/storage/'.$proof)->status())->toBeIn([403, 404]);
    expect($public->get($proof))->toBeNull();
    expect($private->get($proof))->toBe($image->getContent());
    $public->delete($photo);
    $this->get('/storage/'.$photo)->assertNotFound();
});
