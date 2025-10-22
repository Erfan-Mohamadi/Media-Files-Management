<?php
namespace Modules\StorageFiles\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Support\Str;

class StorageFiles extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'storage_files';
    protected $fillable = [
        'user_id', 'name', 'mime_type', 'size', 'path',
        'is_folder', 'parent_id', 'description', 'extension'
    ];

    protected $casts = ['is_folder' => 'boolean', 'size' => 'integer'];
    protected $appends = ['formatted_size', 'url', 'thumbnail_url', 'is_image', 'is_video', 'is_audio'];

    public function user() { return $this->belongsTo(\App\Models\User::class); }
    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id'); }

    public function getFormattedSizeAttribute() {
        return $this->formatBytes($this->size);
    }

    public function getUrlAttribute() {
        return $this->is_folder ? null : $this->getFirstMediaUrl('file');
    }

    public function getThumbnailUrlAttribute() {
        return $this->is_folder ? null : $this->getFirstMediaUrl('file', 'thumb');
    }

    public function getIsImageAttribute() {
        return !$this->is_folder && str_starts_with($this->mime_type ?? '', 'image/');
    }

    public function getIsVideoAttribute() {
        return !$this->is_folder && str_starts_with($this->mime_type ?? '', 'video/');
    }

    public function getIsAudioAttribute() {
        return !$this->is_folder && str_starts_with($this->mime_type ?? '', 'audio/');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('file')->singleFile();
    }

    public function registerMediaConversions($media = null): void
    {
        $this->addMediaConversion('thumb')->width(400)->height(300);
    }

    public function scopeImages($query) {
        return $query->where('is_folder', false)->where('mime_type', 'like', 'image%');
    }

    public function scopeVideos($query) {
        return $query->where('is_folder', false)->where('mime_type', 'like', 'video%');
    }

    public function scopeAudios($query) {
        return $query->where('is_folder', false)->where('mime_type', 'like', 'audio%');
    }

    private function formatBytes($bytes, $precision = 2) {
        if ($bytes == 0) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($file) {
            if ($file->is_folder) {
                $file->path = 'folders/' . time() . '_' . Str::slug($file->name);
            }
        });
    }
}
