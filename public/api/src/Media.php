<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Hero media pipeline: WebP derivatives for images, WebM/MP4 + poster for
 * video. Same output shape as the Node service, using GD and ffmpeg.
 *
 * If ffmpeg is unavailable (common on shared hosting) video uploads fail
 * with a clear message instead of breaking the admin console.
 */
final class Media
{
    private const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'gif'];
    private const VIDEO_EXT = ['mp4', 'mov', 'm4v', 'webm', 'mkv', 'avi'];

    /**
     * @param array{name:string,type:string,tmp_name:string,error:int,size:int} $file
     * @return array<string,mixed>
     */
    public static function processUpload(array $file): array
    {
        $original = (string) ($file['name'] ?? '');
        $ext = strtolower((string) pathinfo($original, PATHINFO_EXTENSION));
        // Stage the raw upload in private storage; only processed derivatives
        // are written to the public hero directory.
        $dir = Storage::tmpDir();
        $rawName = 'src-' . (string) round(microtime(true) * 1000) . '-' . Storage::randomBase36(10) . '.' . $ext;
        $rawPath = $dir . '/' . $rawName;

        $tmp = (string) ($file['tmp_name'] ?? '');
        $moved = is_uploaded_file($tmp) ? @move_uploaded_file($tmp, $rawPath) : @copy($tmp, $rawPath);
        if (!$moved) {
            throw new \RuntimeException('Could not store the uploaded media.');
        }

        try {
            if (in_array($ext, self::IMAGE_EXT, true)) {
                return self::processImage($rawPath, $original);
            }
            if (in_array($ext, self::VIDEO_EXT, true)) {
                return self::processVideo($rawPath, $original);
            }
            throw new \RuntimeException('Unsupported file type. Upload an image (JPG, PNG, WebP) or video (MP4, MOV, WebM).');
        } finally {
            if (is_file($rawPath)) {
                @unlink($rawPath);
            }
        }
    }

    /**
     * Download a remote image and run it through the same WebP pipeline as an
     * uploaded file. Remote fetches are restricted to public HTTP(S) hosts to
     * avoid SSRF against localhost/private networks.
     *
     * @return array<string,mixed>
     */
    public static function importFromUrl(string $url): array
    {
        $url = trim($url);
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            throw new \RuntimeException('Enter a valid HTTP or HTTPS image URL.');
        }
        if (in_array($host, ['localhost', 'localhost.localdomain'], true) || str_ends_with($host, '.local')) {
            throw new \RuntimeException('That host is not allowed.');
        }
        if (filter_var($host, FILTER_VALIDATE_IP)
            && !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
        ) {
            throw new \RuntimeException('That host is not allowed.');
        }
        $addresses = gethostbynamel($host) ?: [];
        foreach ($addresses as $address) {
            if (!filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new \RuntimeException('That host is not allowed.');
            }
        }

        $dir = Storage::tmpDir();
        $tmp = $dir . '/url-' . bin2hex(random_bytes(8)) . '.img';
        $handle = @fopen($tmp, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Could not prepare the image download.');
        }

        $maxBytes = 15 * 1024 * 1024;
        $received = 0;
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_FILE => $handle,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'ArdsonMaritimeMediaBot/1.0',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_WRITEFUNCTION => static function ($ch, string $chunk) use ($handle, &$received, $maxBytes): int {
                $received += strlen($chunk);
                if ($received > $maxBytes) {
                    return 0;
                }
                return fwrite($handle, $chunk);
            },
        ]);
        $ok = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $type = strtolower((string) curl_getinfo($curl, CURLINFO_CONTENT_TYPE));
        $error = curl_error($curl);
        fclose($handle);

        try {
            if ($ok === false || $status < 200 || $status >= 300) {
                throw new \RuntimeException($error !== '' ? 'Could not download the image: ' . $error : 'Could not download the image.');
            }
            if (strncmp($type, 'image/', 6) !== 0) {
                throw new \RuntimeException('That URL did not return an image.');
            }
            $original = basename((string) parse_url($url, PHP_URL_PATH));
            return self::processImage($tmp, $original !== '' ? $original : 'remote-image');
        } finally {
            @unlink($tmp);
        }
    }

    /**
     * @return array<string,mixed>
     */
    private static function processImage(string $source, string $original): array
    {
        $info = @getimagesize($source);
        if ($info === false) {
            throw new \RuntimeException('Unsupported image.');
        }
        [$srcWidth, $srcHeight] = $info;

        $contents = file_get_contents($source);
        $image = $contents !== false ? @imagecreatefromstring($contents) : false;
        if ($image === false) {
            throw new \RuntimeException('Unsupported image.');
        }
        if (!function_exists('imagewebp')) {
            throw new \RuntimeException('WebP support is missing from PHP GD.');
        }

        $stamp = base_convert((string) round(microtime(true) * 1000), 10, 36)
            . '-' . bin2hex(random_bytes(3));
        $base = 'hero-' . $stamp;

        $width = min($srcWidth > 0 ? $srcWidth : 1600, 1600);
        $master = $base . '.webp';
        $small = $base . '-1200.webp';
        $mobile = $base . '-800.webp';

        self::resizeWebp($image, $width, Storage::heroDir() . '/' . $master, 78);

        $smallWidth = min($srcWidth > 0 ? $srcWidth : 1200, 1200);
        self::resizeWebp($image, $smallWidth, Storage::heroDir() . '/' . $small, 74);

        $mobileWidth = min($srcWidth > 0 ? $srcWidth : 800, 800);
        self::resizeWebp($image, $mobileWidth, Storage::heroDir() . '/' . $mobile, 72);

        $bytes = (int) @filesize(Storage::heroDir() . '/' . $master);

        return [
            'type' => 'image',
            'url' => '/uploads/hero/' . $master,
            'srcset' => '/uploads/hero/' . $mobile . ' 800w, '
                . '/uploads/hero/' . $small . ' 1200w, '
                . '/uploads/hero/' . $master . ' 1600w',
            'poster' => null,
            'width' => $width,
            'height' => $srcHeight ?: null,
            'bytes' => $bytes,
            'original' => $original !== '' ? $original : null,
        ];
    }

    /** @param resource|\GdImage $image */
    private static function resizeWebp($image, int $targetWidth, string $output, int $quality): void
    {
        $width = imagesx($image);
        $height = imagesy($image);
        if ($width <= 0 || $height <= 0) {
            throw new \RuntimeException('Invalid image dimensions.');
        }
        $targetWidth = max(1, min($targetWidth, $width));
        $targetHeight = (int) max(1, round($height * ($targetWidth / $width)));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        if (!imagewebp($canvas, $output, $quality)) {
            throw new \RuntimeException('Could not write WebP.');
        }
    }

    /**
     * @return array<string,mixed>
     */
    private static function processVideo(string $source, string $original): array
    {
        $ffmpeg = self::ffmpeg();
        if ($ffmpeg === null) {
            throw new \RuntimeException('Video processing is not available on this server (ffmpeg missing).');
        }

        $stamp = base_convert((string) round(microtime(true) * 1000), 10, 36)
            . '-' . bin2hex(random_bytes(3));
        $base = 'hero-' . $stamp;
        $dir = Storage::heroDir();

        $webm = $dir . '/' . $base . '.webm';
        $mp4 = $dir . '/' . $base . '.mp4';
        $rawPoster = Storage::tmpDir() . '/' . $base . '-raw.png';
        $poster = $dir . '/' . $base . '-poster.webp';

        $filter = 'scale=1920:-2:force_original_aspect_ratio=decrease,fps=24';

        self::run($ffmpeg, [
            '-y', '-i', $source, '-an', '-vf', $filter,
            '-c:v', 'libvpx-vp9', '-row-mt', '1', '-cpu-used', '5',
            '-deadline', 'good', '-crf', '34', '-b:v', '0', $webm,
        ]);

        self::run($ffmpeg, [
            '-y', '-i', $source, '-an', '-vf', $filter,
            '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '28',
            '-pix_fmt', 'yuv420p', '-movflags', '+faststart', $mp4,
        ]);

        $posterUrl = null;
        try {
            self::run($ffmpeg, ['-y', '-ss', '1', '-i', $source, '-frames:v', '1', '-vf', 'scale=2400:-2', $rawPoster]);
        } catch (\Throwable $e) {
            try {
                self::run($ffmpeg, ['-y', '-i', $source, '-frames:v', '1', '-vf', 'scale=2400:-2', $rawPoster]);
            } catch (\Throwable $ignored) {
            }
        }

        if (is_file($rawPoster) && function_exists('imagewebp')) {
            $contents = file_get_contents($rawPoster);
            $image = $contents !== false ? @imagecreatefromstring($contents) : false;
            if ($image !== false) {
                $width = imagesx($image);
                self::resizeWebp($image, min(2400, $width), $poster, 80);
                $posterUrl = '/uploads/hero/' . $base . '-poster.webp';
            }
            @unlink($rawPoster);
        }

        return [
            'type' => 'video',
            'url' => '/uploads/hero/' . $base . '.webm',
            'fallback' => '/uploads/hero/' . $base . '.mp4',
            'poster' => $posterUrl,
            'bytes' => (int) @filesize($webm),
            'original' => $original !== '' ? $original : null,
        ];
    }

    private static function ffmpeg(): ?string
    {
        $configured = (string) App::cfg('media.ffmpeg', '');
        $binary = $configured !== '' ? $configured : 'ffmpeg';

        if (!function_exists('proc_open')) {
            return null;
        }

        $descriptors = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $process = @proc_open([$binary, '-version'], $descriptors, $pipes);
        if (!is_resource($process)) {
            return null;
        }
        stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        return proc_close($process) === 0 ? $binary : null;
    }

    /** @param list<string> $args */
    private static function run(string $binary, array $args): void
    {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = @proc_open(array_merge([$binary], $args), $descriptors, $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException('Media processing failed.');
        }
        fclose($pipes[0]);
        stream_get_contents($pipes[1]);
        $stderr = (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $code = proc_close($process);

        if ($code !== 0) {
            throw new \RuntimeException(trim(substr($stderr, -800)) ?: 'Media processing failed.');
        }
    }
}
