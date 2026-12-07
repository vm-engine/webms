<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Files;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\ValidationException;
use LogicException;
use RuntimeException;
use VmEngine\FileManager\Models\FmFile;
use VmEngine\WebMS\Models\WebmsFile;
use VmEngine\WebMS\WebMS;

/**
 * Creates WebmsFile records from native uploads or vm-engine/file-manager picks.
 */
class WebmsFileStore
{
    /**
     * Validate an upload against webms.uploads and store it under {path}/{Y}/{m}.
     *
     * @throws ValidationException
     */
    public function fromUpload(UploadedFile $upload, string $accept = '*'): WebmsFile
    {
        $wrongType = (string) __($accept === 'image/*' ? 'webms::labels.upload_not_image' : 'webms::labels.upload_wrong_type');

        Validator::make(
            ['file' => $upload],
            ['file' => $this->uploadRules($accept)],
            ['file.extensions' => $wrongType, 'file.mimes' => $wrongType, 'file.mimetypes' => $wrongType],
        )->validate();

        $disk = (string) config('webms.uploads.disk', 'public');
        $directory = trim((string) config('webms.uploads.path', 'webms/uploads'), '/').'/'.now()->format('Y/m');
        $path = $upload->store($directory, $disk);

        if ($path === false) {
            throw new RuntimeException('Could not store the uploaded file.');
        }

        return WebmsFile::create([
            'disk' => $disk,
            'path' => $path,
            'filename' => basename($path),
            'original_name' => $upload->getClientOriginalName(),
            'extension' => strtolower($upload->getClientOriginalExtension()),
            'mime_type' => $upload->getMimeType() ?? 'application/octet-stream',
            'size' => (int) $upload->getSize(),
            'source' => WebmsFile::SOURCE_UPLOAD,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Rule for a file ID coming back from the browser. Every upload and pick creates a record
     * owned by the current user, so anyone else's ID was not picked by them.
     */
    public function pickedRule(): Exists
    {
        return Rule::exists('webms_files', 'id')->where('created_by', Auth::id());
    }

    /**
     * Reference a file-manager file: same disk and path, no copy of the bytes.
     */
    public function fromFileManager(int $fmFileId): WebmsFile
    {
        if (! WebMS::fileManagerEnabled()) {
            throw new LogicException('vm-engine/file-manager is not enabled (webms.file_manager).');
        }

        $fm = FmFile::findOrFail($fmFileId);

        return WebmsFile::create([
            'disk' => $fm->disk,
            'path' => $fm->getStoragePath(),
            'filename' => $fm->filename,
            'original_name' => $fm->original_name,
            'extension' => $fm->extension,
            'mime_type' => $fm->mime_type,
            'size' => (int) $fm->size,
            'thumbnail_path' => $fm->has_thumbnail ? $fm->getThumbnailPath() : null,
            'source' => WebmsFile::SOURCE_FILE_MANAGER,
            'source_id' => $fm->id,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Validation rules for a WebMS upload, from webms.uploads, narrowed by an
     * HTML-style accept filter ("image/*", "video/*", ".pdf,.docx", "*").
     *
     * @return list<string>
     */
    public function uploadRules(string $accept = '*'): array
    {
        $extensions = implode(',', (array) config('webms.uploads.allowed_extensions', []));
        // extensions: checks the client file name; mimes: checks the detected content type.
        // Both are needed: store() names the file after its content, so a renamed HTML
        // file would otherwise be served from the public disk as .html.
        $rules = ['required', 'file', 'max:'.(int) config('webms.uploads.max_kb', 10240), 'extensions:'.$extensions, 'mimes:'.$extensions];

        // Alternatives within one accept list are OR-ed, so each kind becomes one rule.
        $types = array_filter(array_map('trim', explode(',', $accept)), fn (string $type): bool => $type !== '' && $type !== '*');
        $acceptedExtensions = array_map(fn (string $type): string => ltrim($type, '.'), array_filter($types, fn (string $type): bool => str_starts_with($type, '.')));
        $acceptedMimes = array_filter($types, fn (string $type): bool => ! str_starts_with($type, '.'));

        if ($acceptedExtensions !== []) {
            $rules[] = 'extensions:'.implode(',', $acceptedExtensions);
        }

        if ($acceptedMimes !== []) {
            $rules[] = 'mimetypes:'.implode(',', $acceptedMimes);
        }

        return $rules;
    }
}
