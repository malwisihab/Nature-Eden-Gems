<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class GemMedia extends Model
{
    protected $table = 'gem_media';

    protected $fillable = ['gem_id', 'type', 'path', 'sort_order'];

    protected $appends = ['url', 'embed_url'];

    public function gem(): BelongsTo
    {
        return $this->belongsTo(Gem::class);
    }

    // URL yang dipakai view: link luar dipakai langsung, path lokal lewat storage
    protected function url(): Attribute
    {
        return Attribute::get(function () {
            return Str::startsWith($this->path, ['http://', 'https://'])
                ? $this->path
                : asset('storage/' . ltrim($this->path, '/'));
        });
    }

    // Untuk video YouTube: ubah link biasa jadi URL embed (iframe)
    protected function embedUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->type !== 'video') {
                return null;
            }

            if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $this->path, $m)) {
                return 'https://www.youtube.com/embed/' . $m[1];
            }

            return null;
        });
    }
}