<?php

namespace App\Models\Model\SuperAdmin\Video;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title', 'description', 'source_type', 'video_url', 'video_file',
        'thumbnail', 'external_url', 'status', 'order',
    ];

    public static function sourceTypeOptions()
    {
        return [
            'file' => 'Upload Video File',
            'youtube' => 'YouTube',
            'instagram' => 'Instagram (Reel / Post)',
            'tiktok' => 'TikTok',
            'facebook' => 'Facebook (Video / Reel)',
            'url' => 'Direct Video Link (MP4 URL)',
        ];
    }

    public static function platformOptions()
    {
        return [
            'file' => 'Video',
            'youtube' => 'YouTube',
            'instagram' => 'Instagram',
            'tiktok' => 'TikTok',
            'facebook' => 'Facebook',
            'url' => 'Video',
        ];
    }

    protected function getStatusTextAttribute()
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getPlatformLabelAttribute()
    {
        $options = self::platformOptions();
        $type = $this->source_type ?: 'youtube';

        return $options[$type] ?? ucfirst($type);
    }

    public function videoFileUrl()
    {
        return !empty($this->video_file)
            ? asset('uploads/Video/video/' . $this->video_file)
            : null;
    }

    public function getPlayableUrlAttribute()
    {
        if ($this->source_type === 'file') {
            return $this->videoFileUrl();
        }

        if ($this->source_type === 'url') {
            return $this->video_url;
        }

        return null;
    }

    public static function extractYoutubeId($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        $query = [];
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        if (!empty($query['v'])) {
            return $query['v'];
        }

        $path = '/' . trim((string) parse_url($url, PHP_URL_PATH), '/');
        foreach (['/shorts/', '/embed/', '/live/', '/v/', '/youtu.be/'] as $prefix) {
            $pos = strpos($path, $prefix);
            if ($pos !== false) {
                $id = explode('/', substr($path, $pos + strlen($prefix)))[0];
                return $id !== '' ? $id : null;
            }
        }

        // youtu.be short links: host based segment
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (strpos($host, 'youtu.be') !== false) {
            $id = trim((string) parse_url($url, PHP_URL_PATH), '/');
            return $id !== '' ? explode('/', $id)[0] : null;
        }

        return null;
    }

    public static function extractInstagramCode($url)
    {
        $url = trim((string) $url);
        if ($url === '' || !preg_match('#instagram\.com/(p|reel|reels|tv)/([A-Za-z0-9_-]+)#i', $url, $m)) {
            return null;
        }

        $segment = strtolower($m[1]) === 'p' ? 'p' : 'reel';

        return [$segment, $m[2]];
    }

    public static function extractTikTokId($url)
    {
        $url = trim((string) $url);
        if ($url === '' || !preg_match('#tiktok\.com/.*/video/(\d+)#i', $url, $m)) {
            return null;
        }

        return $m[1];
    }

    public function embedUrl()
    {
        $url = trim((string) $this->video_url);

        switch ($this->source_type) {
            case 'youtube':
                $id = self::extractYoutubeId($url);
                return $id
                    ? 'https://www.youtube.com/embed/' . $id . '?autoplay=1&rel=0&modestbranding=1&playsinline=1'
                    : null;

            case 'instagram':
                $parsed = self::extractInstagramCode($url);
                return $parsed
                    ? 'https://www.instagram.com/' . $parsed[0] . '/' . $parsed[1] . '/embed/captioned/'
                    : null;

            case 'tiktok':
                $id = self::extractTikTokId($url);
                return $id
                    ? 'https://www.tiktok.com/embed/v2/' . $id
                    : null;

            case 'facebook':
                return $url !== ''
                    ? 'https://www.facebook.com/plugins/video.php?href=' . urlencode($url) . '&show_text=false&width=560'
                    : null;
        }

        return null;
    }

    public function getIsVerticalAttribute()
    {
        if (in_array($this->source_type, ['instagram', 'tiktok'], true)) {
            return true;
        }

        $url = (string) $this->video_url;

        if ($this->source_type === 'youtube' && strpos($url, '/shorts/') !== false) {
            return true;
        }

        if ($this->source_type === 'facebook' && strpos($url, '/reel/') !== false) {
            return true;
        }

        return false;
    }

    public function thumbnailUrl()
    {
        if (!empty($this->thumbnail)) {
            // Prefer the generated thumbnail; fall back to the original upload
            // when thumbnail generation failed (e.g. very large image).
            if (file_exists(public_path('uploads/Video/thumbnail/' . $this->thumbnail))) {
                return asset('uploads/Video/thumbnail/' . $this->thumbnail);
            }
            if (file_exists(public_path('uploads/Video/' . $this->thumbnail))) {
                return asset('uploads/Video/' . $this->thumbnail);
            }
            return asset('uploads/Video/thumbnail/' . $this->thumbnail);
        }

        if ($this->source_type === 'youtube') {
            $id = self::extractYoutubeId($this->video_url);
            if ($id) {
                return 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg';
            }
        }

        return null;
    }

    public function externalUrl()
    {
        if (!empty($this->external_url)) {
            return $this->external_url;
        }

        if (in_array($this->source_type, ['youtube', 'instagram', 'tiktok', 'facebook'], true)) {
            return $this->video_url ?: null;
        }

        return null;
    }
}
