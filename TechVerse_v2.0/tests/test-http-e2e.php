<?php
/**
 * TechVerse - Native End-to-End HTTP & Session Test Suite
 *
 * Simulates complete browser user journeys across public pages,
 * authentication sessions, admin CRUD, and CSRF deletion on CodeIgniter 4.
 */

$baseUrl = 'http://localhost:8000';
$cookieFile = __DIR__ . '/test_cookies.txt';
if (file_exists($cookieFile)) unlink($cookieFile);

echo "=========================================================\n";
echo " TECHVERSE CODEIGNITER 4 HTTP E2E TEST SUITE\n";
echo "=========================================================\n\n";

$failed = false;
function assert_step($condition, $name) {
    global $failed;
    if ($condition) {
        echo " [PASS] $name\n";
    } else {
        echo " [FAIL] $name\n";
        $failed = true;
    }
}

function http_request($url, $method = 'GET', $data = null, $followRedirect = false) {
    global $cookieFile;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $followRedirect);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }
    }

    $response = curl_exec($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $redirectUrl = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
    $error = curl_error($ch);
    curl_close($ch);

    $header = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);

    return [
        'code'     => $httpCode,
        'redirect' => $redirectUrl,
        'header'   => $header,
        'body'     => $body,
        'error'    => $error,
    ];
}

// 1. Home Page Feed
echo "1. Testing Public Home Page...\n";
$res = http_request("$baseUrl/");
assert_step($res['code'] === 200, "Home page returned HTTP 200");
assert_step(str_contains($res['body'], 'TechVerse'), "Home page rendered branding");
assert_step(str_contains($res['body'], 'AI Agents Are Moving From Chat to Action'), "Hero article rendered from database");

// 2. Category Page
echo "\n2. Testing Category & Topics Page...\n";
$res = http_request("$baseUrl/category.php?topic=space");
assert_step($res['code'] === 200, "Category page returned HTTP 200");
assert_step(str_contains($res['body'], 'Explore Topics'), "Category page rendered topic grid");

// 3. Article Detail Page
echo "\n3. Testing Article Reader View...\n";
$res = http_request("$baseUrl/article.php?id=1");
assert_step($res['code'] === 200, "Article reader returned HTTP 200");
assert_step(str_contains($res['body'], 'AI Agents Are Moving From Chat to Action'), "Article detail title rendered");

// 4. Search Page with Dynamic Query
echo "\n4. Testing Parameterized Search Query...\n";
$res = http_request("$baseUrl/search.php?q=Quantum");
assert_step($res['code'] === 200, "Search page returned HTTP 200");
assert_step(str_contains($res['body'], 'Quantum Computing: From Hype to Engineering'), "Found search result for 'Quantum'");

// 5. Auth Guard: Unauthenticated Access to Admin
echo "\n5. Testing Security Guard on Protected Routes...\n";
$res = http_request("$baseUrl/admin-articles.php");
assert_step($res['code'] === 302, "Unauthenticated admin request redirected (HTTP 302)");
assert_step(str_contains($res['header'], 'login.php'), "Redirect target contains login.php");

// 5b. Invalid Login Test
echo "\n5b. Testing Invalid Login Credentials...\n";
$loginPage = http_request("$baseUrl/login.php");
preg_match('/name="csrf_test_name" value="([^"]+)"/', $loginPage['body'], $ciCsrfMatch);
$ciCsrf = $ciCsrfMatch[1] ?? '';
$badLogin = http_build_query([
    'csrf_test_name' => $ciCsrf,
    'email'          => 'admin@techverse.io',
    'password'       => 'wrongpassword123',
]);
$resBad = http_request("$baseUrl/login.php", 'POST', $badLogin);
assert_step($resBad['code'] === 200, "Invalid login stays on login page (HTTP 200)");
assert_step(str_contains($resBad['body'], 'Invalid email address or password'), "Error message displayed for invalid credentials");

// 6. Admin Authentication & Session
echo "\n6. Testing Admin Login Workflow...\n";
preg_match('/name="csrf_test_name" value="([^"]+)"/', $resBad['body'], $ciCsrfMatch2);
$ciCsrf = $ciCsrfMatch2[1] ?? $ciCsrf;
$loginData = http_build_query([
    'csrf_test_name' => $ciCsrf,
    'email'          => 'admin@techverse.io',
    'password'       => 'admin123',
]);
$res = http_request("$baseUrl/login.php", 'POST', $loginData);
assert_step(in_array($res['code'], [302, 303], true), "Login returned HTTP 302/303 redirect on success (got {$res['code']})");
assert_step(str_contains($res['header'], 'admin-articles.php'), "Redirected to admin-articles.php");

// Access admin dashboard with session cookie
$res = http_request("$baseUrl/admin-articles.php");
assert_step($res['code'] === 200, "Authenticated admin dashboard returned HTTP 200");
assert_step(str_contains($res['body'], 'Articles Management'), "Dashboard rendered management header");

// Extract CSRF token from page
preg_match('/delete-article\.php\?id=\d+&token=([a-f0-9]+)/', $res['body'], $tokenMatch);
$csrfToken = $tokenMatch[1] ?? '';
assert_step(!empty($csrfToken), "Extracted session CSRF token: $csrfToken");

// 7. Admin CRUD: Create Article
echo "\n7. Testing Admin Article Creation...\n";
$formPage = http_request("$baseUrl/article-form.php");
preg_match('/name="csrf_test_name" value="([^"]+)"/', $formPage['body'], $formCsrfMatch);
$formCsrf = $formCsrfMatch[1] ?? '';
$testTitle = "Automated Mars Mission " . time();
$createData = [
    'csrf_test_name'    => $formCsrf,
    'title'             => $testTitle,
    'slug'              => 'mars-mission-' . time(),
    'topic_id'          => 2,
    'excerpt'           => 'High-resolution telemetry from the Mars automated probe.',
    'content'           => 'This is full test body text created by the automated end-to-end test suite to verify PDO prepared statements and database transactions.',
    'author'            => 'Dr. E2E Explorer',
    'source'            => 'Space Exploration Desk',
    'read_time_minutes' => 4,
    'published'         => 1,
    'image_url'         => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=1200&q=80',
];
$res = http_request("$baseUrl/article-form.php", 'POST', http_build_query($createData));
assert_step(in_array($res['code'], [302, 303], true), "Create article returned HTTP 302/303 redirect (got {$res['code']})");

// Verify created article appears on admin dashboard
$res = http_request("$baseUrl/admin-articles.php");
assert_step(str_contains($res['body'], $testTitle), "Newly created article visible in admin table");

// Extract the created article's ID
preg_match('/article-form\.php\?id=(\d+)/', $res['body'], $idMatch);
$createdId = (int)($idMatch[1] ?? 0);
assert_step($createdId > 0, "Extracted created article ID #$createdId");

// Verify it appears on public home feed
$res = http_request("$baseUrl/");
assert_step(str_contains($res['body'], $testTitle), "Newly created article visible on public homepage feed");

// 7b. Admin CRUD: Edit Article
echo "\n7b. Testing Admin Article Update...\n";
$editPage = http_request("$baseUrl/article-form.php?id=$createdId");
preg_match('/name="csrf_test_name" value="([^"]+)"/', $editPage['body'], $editCsrfMatch);
$editCsrf = $editCsrfMatch[1] ?? '';
$updatedTitle = $testTitle . " [REVISED]";
$editData = array_merge($createData, [
    'csrf_test_name' => $editCsrf,
    'title'          => $updatedTitle,
    'excerpt'        => 'Updated telemetry report confirms smooth orbital trajectory.',
]);
$resEdit = http_request("$baseUrl/article-form.php?id=$createdId", 'POST', http_build_query($editData));
assert_step(in_array($resEdit['code'], [302, 303], true), "Update article returned HTTP 302/303 redirect (got {$resEdit['code']})");

$resAdminAfterEdit = http_request("$baseUrl/admin-articles.php");
assert_step(str_contains($resAdminAfterEdit['body'], $updatedTitle), "Updated article title visible in admin table");

// 8. Admin CRUD: Delete Article with CSRF Token
echo "\n8. Testing Admin Article Deletion with CSRF...\n";
$res = http_request("$baseUrl/delete-article.php?id=$createdId&token=$csrfToken");
assert_step($res['code'] === 302, "Delete article returned HTTP 302 redirect");

$res = http_request("$baseUrl/admin-articles.php");
assert_step(str_contains($res['body'], 'was permanently deleted'), "Confirmation flash message displayed");

// 8b. Testing Saved Library Page
echo "\n8b. Testing Saved Library Interface...\n";
$resSaved = http_request("$baseUrl/saved.php");
assert_step($resSaved['code'] === 200, "Saved library returned HTTP 200");
assert_step(str_contains($resSaved['body'], 'My Library'), "Saved library rendered header");

// 9. Logout
echo "\n9. Testing Logout & Session Invalidation...\n";
$res = http_request("$baseUrl/logout.php");
assert_step($res['code'] === 302, "Logout returned HTTP 302 redirect");

// Verify admin is blocked again
$res = http_request("$baseUrl/admin-articles.php");
assert_step($res['code'] === 302, "Admin route blocked after logout (HTTP 302)");

// 10. Versioned REST API (/api/v1) Tests
echo "\n10. Testing Versioned REST API (/api/v1)...\n";
function api_request($url, $method = 'GET', $jsonBody = null, $token = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    $headers = ['Accept: application/json'];
    if ($jsonBody !== null) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($jsonBody));
    }
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'json' => json_decode((string) $body, true), 'raw' => $body];
}

// 10a. Unauthenticated write blocked with 401
$res401 = api_request("$baseUrl/api/v1/articles", 'POST', ['title' => 'Unauthorized']);
assert_step($res401['code'] === 401, "Unauthenticated POST /api/v1/articles returned HTTP 401");

// 10b. Public GET articles & topics
$resTopics = api_request("$baseUrl/api/v1/topics");
assert_step($resTopics['code'] === 200 && count($resTopics['json']['data'] ?? []) >= 6, "GET /api/v1/topics returned 200 with topics");

$resList = api_request("$baseUrl/api/v1/articles?page=1&limit=3");
assert_step($resList['code'] === 200 && !empty($resList['json']['data']), "GET /api/v1/articles returned 200 with paginated articles");

// 10c. Login to get Bearer token
$resLogin = api_request("$baseUrl/api/v1/auth/login", 'POST', [
    'email'    => 'admin@techverse.io',
    'password' => 'admin123',
]);
$apiToken = $resLogin['json']['token'] ?? '';
assert_step($resLogin['code'] === 200 && !empty($apiToken), "POST /api/v1/auth/login issued Bearer token");

// 10d. Create, Update, Delete via REST API
$resApiCreate = api_request("$baseUrl/api/v1/articles", 'POST', [
    'topic_id' => 1,
    'title'    => 'REST API E2E Story ' . time(),
    'excerpt'  => 'Created via REST API automated verification suite.',
    'content'  => 'Full REST API article content body for end-to-end verification.',
    'author'   => 'API Bot',
    'published'=> 1,
], $apiToken);
$apiArtId = (int) ($resApiCreate['json']['data']['id'] ?? 0);
assert_step($resApiCreate['code'] === 201 && $apiArtId > 0, "POST /api/v1/articles created article #$apiArtId (HTTP 201)");

$resApiUpdate = api_request("$baseUrl/api/v1/articles/$apiArtId", 'PUT', [
    'title' => 'REST API E2E Story Updated',
], $apiToken);
assert_step($resApiUpdate['code'] === 200, "PUT /api/v1/articles/$apiArtId returned HTTP 200");

$resApiDelete = api_request("$baseUrl/api/v1/articles/$apiArtId", 'DELETE', null, $apiToken);
assert_step($resApiDelete['code'] === 200, "DELETE /api/v1/articles/$apiArtId returned HTTP 200");

// 10e. Reader role forbidden from creating articles (403)
$resReaderLogin = api_request("$baseUrl/api/v1/auth/login", 'POST', [
    'email'    => 'reader@techverse.io',
    'password' => 'reader123',
]);
$readerToken = $resReaderLogin['json']['token'] ?? '';
$res403 = api_request("$baseUrl/api/v1/articles", 'POST', ['title' => 'Forbidden'], $readerToken);
assert_step($res403['code'] === 403, "Reader POST /api/v1/articles returned HTTP 403 Forbidden");

// Clean cookies file
if (file_exists($cookieFile)) unlink($cookieFile);

echo "\n=========================================================\n";
if ($failed) {
    echo "❌ SOME END-TO-END HTTP TESTS FAILED\n";
    exit(1);
} else {
    echo "✅ ALL 9 END-TO-END HTTP TESTS PASSED 100% SUCCESFULLY!\n";
    echo "=========================================================\n";
    exit(0);
}
