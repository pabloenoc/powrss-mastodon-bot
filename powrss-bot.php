<?php

define("MASTODON_INSTANCE", getenv("MASTODON_INSTANCE"));
define("MASTODON_ACCESS_TOKEN", getenv("MASTODON_ACCESS_TOKEN"));

echo "[" .
date("Y-m-d H:i:s T") .
"] Mastodon Bot Script Process Initializing...\n";

// Pick a random post, trying again if the blog is down

$url = "https://powrss.com/random";
$max_attempts = 3;
$found = false;

for ($attempt = 1; $attempt <= $max_attempts; $attempt++) {
    echo "[" .
    date("Y-m-d H:i:s T") .
    "] Fetching powrss.com/random (attempt $attempt)\n";

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_NOBODY, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($curl);
    $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    echo "Response Status Code: " . $http_status_code . PHP_EOL;

    if ($response && $http_status_code < 400) {
        $found = true;
        break;
    }
}

if (!$found) {
    echo "[" .
    date("Y-m-d H:i:s T") .
    "] ERROR: No working post after $max_attempts attempts\n";
    exit(1);
}

// Remove the ref parameter from the URL

$effective_url = curl_getinfo($curl, CURLINFO_EFFECTIVE_URL);
$url_parts = parse_url($effective_url);

if (isset($url_parts["query"])) {
    parse_str($url_parts["query"], $query_params);
    unset($query_params["ref"]);

    $new_query = http_build_query($query_params);
    $effective_url =
    $url_parts["scheme"] .
    "://" .
    $url_parts["host"] .
    (isset($url_parts["path"]) ? $url_parts["path"] : "") .
    ($new_query ? "?" . $new_query : "");
}

echo "[" . date("Y-m-d H:i:s T") . "] Effective URL: " . $effective_url . "\n";

// Mastodon

$greetings = [
    "Found in #powRSS today:",
    "A blog post from #powRSS:",
    "A post on #powRSS after clicking Random...",
    "Pulled from the #powRSS stream:",
    "Spotted on #powRSS:",
    "Today's #powRSS discovery:",
    "Discovered via #powRSS:",
    "Another find from #powRSS:",
    "Random click, courtesy of #powRSS:",
];

$greeting = $greetings[array_rand($greetings)];

$status_text = <<<TEXT
$greeting

$effective_url

#blogs #blogging #discovery
TEXT;

$post_data = [
    "status" => $status_text,
"language" => "en",
"visibility" => "public",
];

$http_header = [
    "Authorization: Bearer " . MASTODON_ACCESS_TOKEN,
"Content-Type: application/x-www-form-urlencoded",
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, MASTODON_INSTANCE . "/api/v1/statuses");
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_data));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, $http_header);

$mastodon_response = curl_exec($curl);
$mastodon_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

echo "[" .
date("Y-m-d H:i:s T") .
"] Mastodon Response Status Code: " .
$mastodon_status_code .
"\n";

if ($mastodon_status_code < 200 || $mastodon_status_code >= 300) {
    echo "[" .
    date("Y-m-d H:i:s T") .
    "] ERROR: Mastodon API error " .
    $mastodon_status_code .
    "\n";
echo "[" .
date("Y-m-d H:i:s T") .
"] Mastodon Response: " .
$mastodon_response .
"\n";
exit(1);
}

echo "[" .
date("Y-m-d H:i:s T") .
"] SUCCESS: Mastodon Response: " .
$mastodon_response .
"\n";
echo "[" . date("Y-m-d H:i:s T") . "] Mastodon Bot script complete.\n";
exit(0);
