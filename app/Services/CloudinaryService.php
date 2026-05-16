<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary(
            Configuration::instance([
                'cloud' => [
                    'cloud_name' => config('cloudinary.cloud_name'),
                    'api_key'    => config('cloudinary.api_key'),
                    'api_secret' => config('cloudinary.api_secret'),
                ],
                'url' => ['secure' => true],
            ])
        );
    }

    // uploads a file to Cloudinary and returns the public URL, public_id, size and format
    // resource_type is auto-detected from mime type so PDFs go as 'raw', images as 'image', etc.
    public function upload(UploadedFile $file, string $folder = 'synapse/documents'): array
    {
        $mime = $file->getMimeType();

        $resourceType = match(true) {
            str_starts_with($mime, 'image/') => 'image',
            str_starts_with($mime, 'video/') => 'video',
            default                          => 'raw',
        };

        $result = $this->cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder'         => $folder,
                'resource_type'  => $resourceType,
                'use_filename'   => true,
                'unique_filename'=> true,
            ]
        );

        return [
            'url'           => $result['secure_url'],
            'public_id'     => $result['public_id'],
            'resource_type' => $resourceType,
            'bytes'         => $result['bytes'],
            'format'        => $result['format'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION),
        ];
    }

    // removes a file from Cloudinary — pass the resource_type that was used during upload
    public function delete(string $publicId, string $resourceType = 'raw'): void
    {
        $this->cloudinary->uploadApi()->destroy($publicId, ['resource_type' => $resourceType]);
    }
}
