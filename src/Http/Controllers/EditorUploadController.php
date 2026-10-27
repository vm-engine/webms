<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use VmEngine\WebMS\Files\WebmsFileStore;

/**
 * Jodit's built-in uploader endpoint (used when vm-engine/file-manager is not
 * enabled). Answers in Jodit's native IUploaderAnswer format.
 */
final class EditorUploadController
{
    public function __invoke(Request $request, WebmsFileStore $store): JsonResponse
    {
        /** @var list<UploadedFile> $uploads */
        $uploads = array_values(array_filter((array) $request->file('files', []), fn ($file): bool => $file instanceof UploadedFile));

        $files = [];
        $isImages = [];

        try {
            foreach ($uploads as $upload) {
                $stored = $store->fromUpload($upload);
                $files[] = $stored->getUrl();
                $isImages[] = $stored->isImage();
            }
        } catch (ValidationException $e) {
            return $this->answer(false, [], [], array_values($e->validator->errors()->all()), 422);
        }

        if ($files === []) {
            return $this->answer(false, [], [], [(string) __('webms::labels.upload_no_file')], 422);
        }

        return $this->answer(true, $files, $isImages, []);
    }

    /**
     * @param  list<string>  $files
     * @param  list<bool>  $isImages
     * @param  list<string>  $messages
     */
    private function answer(bool $success, array $files, array $isImages, array $messages, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'time' => now()->toDateTimeString(),
            'data' => [
                'files' => $files,
                'isImages' => $isImages,
                'baseurl' => '',
                'path' => '',
                'messages' => $messages,
            ],
        ], $status);
    }
}
