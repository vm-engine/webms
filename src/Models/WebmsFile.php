<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use VmEngine\WebMS\Database\Factories\WebmsFileFactory;

/**
 * A file used by WebMS content (album images, download files, media galleries).
 * Either uploaded through WebMS or a reference to a vm-engine/file-manager file
 * (same stored bytes, no copy). Mirrors the FmFile surface the CMS relies on.
 *
 * @property int $id
 * @property string $disk
 * @property string $path
 * @property string $filename
 * @property string $original_name
 * @property string $extension
 * @property string $mime_type
 * @property int $size
 * @property string|null $thumbnail_path
 * @property string $source 'upload' | 'file-manager'
 * @property int|null $source_id
 * @property int|null $created_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class WebmsFile extends Model
{
    /** @use HasFactory<WebmsFileFactory> */
    use HasFactory;

    public const SOURCE_UPLOAD = 'upload';

    public const SOURCE_FILE_MANAGER = 'file-manager';

    protected $table = 'webms_files';

    protected static function newFactory(): WebmsFileFactory
    {
        return WebmsFileFactory::new();
    }

    protected $fillable = [
        'disk',
        'path',
        'filename',
        'original_name',
        'extension',
        'mime_type',
        'size',
        'thumbnail_path',
        'source',
        'source_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'source_id' => 'integer',
            'created_by' => 'integer',
        ];
    }

    public function getStoragePath(): string
    {
        return $this->path;
    }

    /**
     * Path-only URL (no host), so links survive proxies and domain changes.
     */
    public function getUrl(): string
    {
        return $this->pathOnlyUrl($this->path);
    }

    /**
     * The stored thumbnail when there is one, else the file itself.
     */
    public function getThumbnailUrl(): string
    {
        return $this->thumbnail_path !== null ? $this->pathOnlyUrl($this->thumbnail_path) : $this->getUrl();
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function getHumanSize(): string
    {
        return self::formatBytes($this->size);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 1).' MB';
    }

    private function pathOnlyUrl(string $path): string
    {
        $url = Storage::disk($this->disk)->url($path);
        $urlPath = parse_url($url, PHP_URL_PATH);

        return is_string($urlPath) ? $urlPath : $url;
    }
}
