<?php

// Unofficial Madrid Cultural Agenda API client for PHP.
// Not affiliated with Madrid Cultural Agenda. Endpoint reference: https://maviapi.com/apis/madrid-cultural-agenda

declare(strict_types=1);

namespace MadridCulturalAgendaSdk;

/** An error status answered by the API. */
class ApiError extends \RuntimeException
{
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $message,
    ) {
        parent::__construct("$status $errorCode: $message", $status);
    }
}

class MadridCulturalAgendaClient
{
    public const DEMO_KEY = 'mvk_test_playground_5f3c1a8d';

    private string $apiKey;
    private string $baseUrl;

    /**
     * With no $apiKey it uses the MAVIAPI_API_KEY environment variable, then the
     * shared demo key.
     */
    public function __construct(?string $apiKey = null, ?string $baseUrl = null, private int $timeout = 120)
    {
        $this->apiKey = $apiKey ?: (getenv('MAVIAPI_API_KEY') ?: self::DEMO_KEY);
        $root = $baseUrl ?: (getenv('MAVIAPI_BASE_URL') ?: 'https://api.maviapi.com');
        $this->baseUrl = rtrim($root, '/') . '/v1/sites/madrid-cultural-agenda';
    }

    /**
     * Cultural events of Madrid's city agenda whose date range overlaps a window, ordered
     * by start date then id, in pages.
     *
     * Events already running when the window starts are included. Also returns the total
     * for the query, the page count and whether another page exists. The city publishes
     * its agenda about 100 days ahead, so windows further out return only what it already
     * lists.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $days (integer): window from today (Madrid time) through today + days; 0 = today
     *     only. Ignored when from or to is given
     *   $page (integer): page number, from 1
     *   $page_size (integer): events per page, 1 to 200 (default 50)
     *   $category (string): activity type, a top-level type (includes its subtypes) or a
     *     subtype such as Musica/Flamenco. Case and accents do not matter. An unknown type
     *     is an error listing the known ones
     *   $from (string): window start date YYYY-MM-DD; overrides days. Alone, the window
     *     is that single day
     *   $to (string): window end date YYYY-MM-DD, inclusive. Without from, the window
     *     starts today
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function events(?int $days = null, ?int $page = null, ?int $page_size = null, ?string $category = null, ?string $from = null, ?string $to = null, ?int $max_age = null): array
    {
        return $this->get('/events', ['days' => $days, 'page' => $page, 'page_size' => $page_size, 'category' => $category, 'from' => $from, 'to' => $to, 'max_age' => $max_age]);
    }

    /**
     * @param array<string, scalar|null> $params
     * @return array<string, mixed>
     */
    private function get(string $path, array $params): array
    {
        $query = [];
        foreach ($params as $name => $value) {
            if ($value === null) {
                continue;
            }
            $text = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            $token = '{' . $name . '}';
            if (str_contains($path, $token)) {
                $path = str_replace($token, rawurlencode($text), $path);
            } else {
                $query[$name] = $text;
            }
        }
        $curl = curl_init($this->baseUrl . $path . ($query ? '?' . http_build_query($query) : ''));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_USERAGENT => 'madrid-cultural-agenda-unofficial-sdk/0.1.0 (php)',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->apiKey, 'Accept: application/json'],
        ]);
        $body = curl_exec($curl);
        if ($body === false) {
            throw new ApiError(0, 'network_error', curl_error($curl));
        }
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $data = json_decode($body, true);
        if ($status >= 400) {
            $detail = is_array($data) ? $data : [];
            throw new ApiError(
                $status,
                (string) ($detail['error'] ?? 'http_error'),
                (string) ($detail['message'] ?? substr($body, 0, 200)),
            );
        }
        return is_array($data) ? $data : [];
    }
}
