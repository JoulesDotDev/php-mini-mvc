<?php

class RateLimit
{
    private static $maxRequests = 60; // Max requests per window
    private static $windowSeconds = 60; // Time window in seconds

    public static function check()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $key = 'rate_limit_' . md5($ip);

        // Use a simple session-based approach for rate limiting if file cache is too complex.
        // Or better yet, we can use a temporary file to store IP rate limits.

        $cacheDir = ROOT_DIR . "/Logs/RateLimit";
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0777, true);
        }

        $file = $cacheDir . '/' . $key . '.json';
        $now = time();

        $data = [
            'count' => 0,
            'reset_time' => $now + self::$windowSeconds
        ];

        if (file_exists($file)) {
            $content = file_get_contents($file);
            if ($content) {
                $cacheData = json_decode($content, true);
                if ($cacheData && isset($cacheData['reset_time'])) {
                    if ($now < $cacheData['reset_time']) {
                        $data = $cacheData;
                    }
                }
            }
        }

        $data['count']++;

        if ($data['count'] > self::$maxRequests) {
            http_response_code(429);
            header('Retry-After: ' . ($data['reset_time'] - $now));
            JSON(429, "Too Many Requests");
            exit;
        }

        file_put_contents($file, json_encode($data));
    }
}

RateLimit::check();
