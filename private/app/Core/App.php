<?php
declare(strict_types=1);

namespace App\Core;

use App\Admin;
use App\Controllers\ApiController;
use App\Controllers\InsightsController;
use App\Controllers\InstallController;
use App\Controllers\SiteController;

final class App
{
    public static function run(): void
    {
        Session::start();
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = '/' . trim(rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');

        // Missing static files should not boot the whole site.
        if (preg_match('#^/(assets|uploads)/#', $path)) {
            http_response_code(404);
            exit('Not found');
        }

        $router = new Router();

        if (!Config::installed()) {
            $router->get('install', [InstallController::class, 'form']);
            $router->post('install', [InstallController::class, 'install']);
            if (!$router->dispatch($method, $path)) {
                redirect('/install');
            }
            return;
        }

        header('X-Content-Type-Options: nosniff');
        self::migrateIfUpdated();
        if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains'); // browsers stay on HTTPS
        }
        $admin = trim(admin_path(), '/');

        if ($path === '/' . $admin || str_starts_with($path, '/' . $admin . '/')) {
            header('X-Frame-Options: SAMEORIGIN');
            header('Cache-Control: no-store, private');
            header('X-Robots-Tag: noindex, nofollow');
            self::adminRoutes($router, $admin);
            if (!$router->dispatch($method, $path)) {
                http_response_code(404);
                echo View::render('admin/forbidden', ['title' => 'Page not found', 'notFound' => true], 'admin/layout');
            }
            return;
        }

        // CRM-only area: dashboard and enquiries with the admin logins, nothing else.
        if ($path === '/' . Auth::CRM_PATH || str_starts_with($path, '/' . Auth::CRM_PATH . '/')) {
            Auth::enterCrm();
            header('X-Frame-Options: SAMEORIGIN');
            header('Cache-Control: no-store, private');
            header('X-Robots-Tag: noindex, nofollow');
            self::crmRoutes($router, Auth::CRM_PATH);
            if (!$router->dispatch($method, $path)) {
                http_response_code(404);
                echo View::render('admin/forbidden', ['title' => 'Page not found', 'notFound' => true], 'admin/layout');
            }
            return;
        }

        // One-time deploy hook (FTP deploys without shell access); closed unless a fresh token file exists.
        if ($method === 'POST' && $path === '/_deploy') {
            (new \App\Controllers\DeployController())->run();
        }

        // Private website insights (own password, separate from the admin login).
        if ($path === '/pk-insights' || str_starts_with($path, '/pk-insights/')) {
            header('X-Frame-Options: DENY');
            header('Cache-Control: no-store, private');
            header('X-Robots-Tag: noindex, nofollow');
            $router->get('pk-insights', [InsightsController::class, 'index']);
            $router->post('pk-insights', [InsightsController::class, 'login']);
            $router->post('pk-insights/logout', [InsightsController::class, 'logout']);
            if (!$router->dispatch($method, $path)) {
                redirect('/pk-insights/');
            }
            return;
        }

        // Approve or hide a review from the signed link in the email (no sign-in; not tracked or indexed).
        if ($path === '/review-approval' || $path === '/review-approval/') {
            header('X-Frame-Options: DENY');
            header('Cache-Control: no-store, private');
            header('X-Robots-Tag: noindex, nofollow');
            header('Referrer-Policy: no-referrer');
            $router->get('review-approval', [\App\Controllers\ReviewApprovalController::class, 'show']);
            $router->post('review-approval', [\App\Controllers\ReviewApprovalController::class, 'act']);
            $router->dispatch($method, $path);
            return;
        }

        // Public site ------------------------------------------------------
        self::applyRedirects($path);
        Insights::track($path);

        // Canonical trailing slash for page URLs (not files like sitemap.xml).
        if ($method === 'GET' && $path !== '/' && !str_contains(basename($path), '.') && !str_ends_with((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') && !str_starts_with($path, '/api/')) {
            $qs = $_SERVER['QUERY_STRING'] ?? '';
            redirect($path . '/' . ($qs !== '' ? '?' . $qs : ''), 301);
        }

        if (Settings::bool('maintenance_mode') && !Auth::check() && !str_starts_with($path, '/api/')) {
            http_response_code(503);
            header('Retry-After: 3600');
            echo View::render('site/maintenance');
            return;
        }

        $router->get('', [SiteController::class, 'home']);
        $router->get('safaris', [SiteController::class, 'safaris']);
        $router->get('safaris/{slug}', [SiteController::class, 'safari']);
        // Multi-day journeys were retired: the business offers safaris only.
        $router->get('journeys', fn () => redirect('/safaris/', 301));
        $router->get('journeys/{slug}', fn (string $slug) => redirect('/safaris/', 301));
        // The Field Journal was removed; old links go to the Jawai guide.
        $router->get('journal', fn () => redirect('/jawai/', 301));
        $router->get('journal/{slug}', fn (string $slug) => redirect('/jawai/', 301));
        $router->get('gallery', [SiteController::class, 'gallery']);
        $router->get('faq', [SiteController::class, 'faq']);
        $router->get('about', [SiteController::class, 'about']);
        $router->get('contact', [SiteController::class, 'contact']);
        $router->get('photo-credits', [SiteController::class, 'credits']);
        $router->get('book-a-safari', [SiteController::class, 'plan']);
        $router->get('experiences', fn () => redirect('/safaris/', 301)); // no index page for /experiences/
        $router->get('plan-your-journey', fn () => redirect('/book-a-safari/', 301));
        $router->get('sitemap.xml', [SiteController::class, 'sitemap']);
        $router->get('robots.txt', [SiteController::class, 'robots']);
        $router->get('llms.txt', [SiteController::class, 'llms']);
        $router->get('api/token', [ApiController::class, 'token']);
        $router->post('api/click', [ApiController::class, 'click']);
        $router->post('api/enquiry', [ApiController::class, 'enquiry']);
        $router->post('api/contact', [ApiController::class, 'contact']);
        $router->post('api/review', [ApiController::class, 'review']);
        $router->get('write-a-review', [SiteController::class, 'writeReview']);
        $router->get('review', fn () => redirect('/write-a-review/', 301));
        $router->get('reviews', [SiteController::class, 'reviews']);
        $router->get('install', fn () => redirect('/'));
        $router->get('{path:.+}', [SiteController::class, 'page']);

        if (!$router->dispatch($method, $path)) {
            (new SiteController())->notFound();
        }
    }

    /** The CRM keeps only sign-in, profile, dashboard and enquiry routes. */
    private static function crmRoutes(Router $r, string $a): void
    {
        $r->get("$a/login", [Admin\AuthController::class, 'loginForm']);
        $r->post("$a/login", [Admin\AuthController::class, 'login']);
        $r->post("$a/logout", [Admin\AuthController::class, 'logout']);
        $r->get("$a/profile", [Admin\AuthController::class, 'profile']);
        $r->post("$a/profile", [Admin\AuthController::class, 'saveProfile']);
        $r->get($a, [Admin\DashboardController::class, 'index']);
        $r->get("$a/enquiries", [Admin\EnquiryController::class, 'index']);
        $r->get("$a/enquiries/export", [Admin\EnquiryController::class, 'export']);
        $r->post("$a/enquiries/bulk", [Admin\EnquiryController::class, 'bulk']);
        $r->get("$a/enquiries/{id:\d+}", [Admin\EnquiryController::class, 'show']);
        $r->post("$a/enquiries/{id:\d+}", [Admin\EnquiryController::class, 'update']);
        $r->post("$a/enquiries/{id:\d+}/note", [Admin\EnquiryController::class, 'note']);
        $r->post("$a/enquiries/{id:\d+}/delete", [Admin\EnquiryController::class, 'delete']);
        $r->get("$a/reviews", [Admin\ReviewController::class, 'index']);
        $r->get("$a/reviews/new", [Admin\ReviewController::class, 'create']);
        $r->post("$a/reviews/new", [Admin\ReviewController::class, 'store']);
        $r->get("$a/reviews/{id:\d+}/edit", [Admin\ReviewController::class, 'edit']);
        $r->post("$a/reviews/{id:\d+}/edit", [Admin\ReviewController::class, 'update']);
        $r->post("$a/reviews/{id:\d+}/{action}", [Admin\ReviewController::class, 'act']);
    }

    private static function adminRoutes(Router $r, string $a): void
    {
        $r->get("$a/login", [Admin\AuthController::class, 'loginForm']);
        $r->post("$a/login", [Admin\AuthController::class, 'login']);
        $r->post("$a/logout", [Admin\AuthController::class, 'logout']);
        $r->get("$a/profile", [Admin\AuthController::class, 'profile']);
        $r->post("$a/profile", [Admin\AuthController::class, 'saveProfile']);

        $r->get($a, [Admin\DashboardController::class, 'index']);

        $r->get("$a/enquiries", [Admin\EnquiryController::class, 'index']);
        $r->get("$a/enquiries/export", [Admin\EnquiryController::class, 'export']);
        $r->post("$a/enquiries/bulk", [Admin\EnquiryController::class, 'bulk']);
        $r->get("$a/enquiries/{id:\d+}", [Admin\EnquiryController::class, 'show']);
        $r->post("$a/enquiries/{id:\d+}", [Admin\EnquiryController::class, 'update']);
        $r->post("$a/enquiries/{id:\d+}/note", [Admin\EnquiryController::class, 'note']);
        $r->post("$a/enquiries/{id:\d+}/delete", [Admin\EnquiryController::class, 'delete']);

        $r->get("$a/reviews", [Admin\ReviewController::class, 'index']);
        $r->get("$a/reviews/new", [Admin\ReviewController::class, 'create']);
        $r->post("$a/reviews/new", [Admin\ReviewController::class, 'store']);
        $r->get("$a/reviews/{id:\d+}/edit", [Admin\ReviewController::class, 'edit']);
        $r->post("$a/reviews/{id:\d+}/edit", [Admin\ReviewController::class, 'update']);
        $r->post("$a/reviews/{id:\d+}/{action}", [Admin\ReviewController::class, 'act']);

        $r->get("$a/content/{res}", [Admin\ContentController::class, 'index']);
        $r->get("$a/content/{res}/new", [Admin\ContentController::class, 'create']);
        $r->post("$a/content/{res}/new", [Admin\ContentController::class, 'store']);
        $r->post("$a/content/{res}/reorder", [Admin\ContentController::class, 'reorder']);
        $r->get("$a/content/{res}/{id:\d+}", [Admin\ContentController::class, 'edit']);
        $r->post("$a/content/{res}/{id:\d+}", [Admin\ContentController::class, 'update']);
        $r->post("$a/content/{res}/{id:\d+}/delete", [Admin\ContentController::class, 'delete']);
        $r->post("$a/content/{res}/{id:\d+}/duplicate", [Admin\ContentController::class, 'duplicate']);

        $r->get("$a/media", [Admin\MediaController::class, 'index']);
        $r->get("$a/media/picker", [Admin\MediaController::class, 'picker']);
        $r->get("$a/media/find", [Admin\MediaController::class, 'find']);
        $r->post("$a/media/find/import", [Admin\MediaController::class, 'importSelected']);
        $r->post("$a/media/find/pack", [Admin\MediaController::class, 'pack']);
        $r->post("$a/media/find/recommended", [Admin\MediaController::class, 'recommended']);
        $r->post("$a/media/find/apply", [Admin\MediaController::class, 'apply']);
        $r->post("$a/media/upload", [Admin\MediaController::class, 'upload']);
        $r->post("$a/media/{id:\d+}", [Admin\MediaController::class, 'update']);
        $r->post("$a/media/{id:\d+}/delete", [Admin\MediaController::class, 'delete']);

        $r->get("$a/menu", [Admin\MenuController::class, 'index']);
        $r->post("$a/menu", [Admin\MenuController::class, 'save']);

        $r->get("$a/seo", [Admin\SeoController::class, 'index']);
        $r->get("$a/seo/robots", [Admin\SeoController::class, 'robots']);
        $r->post("$a/seo/robots", [Admin\SeoController::class, 'saveRobots']);

        $r->get("$a/settings", fn () => redirect(admin_url('settings/general')));
        $r->post("$a/settings/email/test", [Admin\SettingsController::class, 'testEmail']);
        $r->get("$a/settings/{group}", [Admin\SettingsController::class, 'edit']);
        $r->post("$a/settings/{group}", [Admin\SettingsController::class, 'save']);
        $r->get("$a/email-log", [Admin\SettingsController::class, 'emailLog']);
        $r->post("$a/email-log/clear", [Admin\SettingsController::class, 'clearEmailLog']);

        $r->get("$a/users", [Admin\UserController::class, 'index']);
        $r->get("$a/users/new", [Admin\UserController::class, 'edit']);
        $r->post("$a/users/new", [Admin\UserController::class, 'save']);
        $r->get("$a/users/{id:\d+}", [Admin\UserController::class, 'edit']);
        $r->post("$a/users/{id:\d+}", [Admin\UserController::class, 'save']);
        $r->post("$a/users/{id:\d+}/delete", [Admin\UserController::class, 'delete']);

        $r->get("$a/audit", [Admin\DashboardController::class, 'audit']);
        $r->get("$a/system", [Admin\DashboardController::class, 'system']);
        $r->post("$a/demo/{action}", [Admin\DashboardController::class, 'demo']);
        $r->post("$a/system/reset", [Admin\DashboardController::class, 'resetSite']);
        $r->post("$a/system/refresh-content", [Admin\DashboardController::class, 'refreshContent']);
    }

    /** After uploading a new version, create any new tables/columns automatically (once). */
    /** 2.13.3: fuller best-time guide; drive times on the places page measured from Bera. */
    public const GUIDE_FIXES = [
        ['<h2>What to pack</h2>
<ul>
<li>Winter: warm layers, a hat and gloves for early drives</li>
<li>Summer: light, neutral clothing, a scarf and plenty of water</li>
<li>All year: binoculars, sunscreen and a camera with a long lens</li>
</ul>', '<h2>Season by season</h2>
<h3>Winter (November to February): peak season</h3>
<p>Clear skies, pleasant days and cold mornings. Leopards bask on the rocks in the early sun and the dam is full of migrant birds. It is also the busiest time, especially from Diwali to New Year. More: <a href="/jawai-in-winter/">Jawai in winter</a>.</p>
<h3>Summer (April to June): hot and quiet</h3>
<p>Afternoons often pass 40°C, so drives keep to dawn and dusk. Vegetation is thin, roads are quiet and wildlife stays close to water. More: <a href="/jawai-in-summer/">Jawai in summer</a>.</p>
<h3>Monsoon (July to September): green and dramatic</h3>
<p>The dam fills, the granite hills turn green and visitors are few. Rain can change routes or shorten a drive, and thicker cover makes leopards harder to spot. More: <a href="/jawai-in-monsoon/">Jawai in the monsoon</a>.</p>

<h2>Safari timings through the year</h2>
<p>Safaris run in the morning (about 6:00 to 9:00 AM) and evening (about 4:00 to 7:00 PM). Start times move a little with sunrise and sunset: earlier in summer, a touch later on winter mornings. See <a href="/morning-vs-evening-jawai-safari/">morning vs evening safari</a>.</p>

<h2>Planning tips</h2>
<ul>
<li><strong>Book early</strong> for December, January and holiday weekends: one to two weeks ahead.</li>
<li><strong>Stay two nights</strong> for three drives and a much better chance of leopards. See the <a href="/jawai-itinerary/">2-day itinerary</a>.</li>
<li><strong>Combine Jawai</strong> with Udaipur (about 2.5 hours), Jodhpur, Ranakpur or Kumbhalgarh. See <a href="/jawai/how-to-reach/">how to reach Jawai</a>.</li>
</ul>

<h2>What to bring</h2>
<ul>
<li><strong>Winter:</strong> a warm jacket, cap or beanie and gloves for early drives in the open jeep</li>
<li><strong>Summer:</strong> light, breathable, neutral clothing, a wide-brim hat and plenty of water</li>
<li><strong>Monsoon:</strong> a rain jacket or poncho and a cover for your camera</li>
<li><strong>All year:</strong> binoculars, sunscreen, sunglasses and a camera with a long lens</li>
</ul>
<p>The full list is in <a href="/what-to-wear-on-jawai-safari/">what to wear on a Jawai safari</a>. Ready to go? <a href="/book-a-safari/">Book a Jawai safari</a>.</p>'],
        ['How many days do I need in Jawai? | Two nights is the minimum for a fair chance at leopards. Three nights gives you more drives and time for the dam and villages.', 'How many days do I need in Jawai? | Two nights is the minimum for a fair chance at leopards. Three nights gives you more drives and time for the dam and villages.
What is the best time of day for a Jawai safari? | Both drives are good: mornings (about 6:00 to 9:00 AM) are cool with soft light, and evenings (about 4:00 to 7:00 PM) bring leopards onto the warm rocks in golden light.
When should I book a Jawai safari? | For December, January and holiday weekends, book one to two weeks ahead. Outside peak season a few days is usually enough.'],
        ['Best Time to Visit Jawai: Month-by-Month Guide', 'Best Time to Visit Jawai: Season, Weather & Month Guide'],
        ['When to visit Jawai for leopards and birds. Weather, temperatures and wildlife in winter, summer and the monsoon, month by month.', 'The best time to visit Jawai is October to March. Weather, leopards and birds month by month, safari timings, planning tips and what to bring.'],
        ['A 15th-century marble temple famous for its hundreds of carved pillars, about two hours away. Combine it with Kumbhalgarh.', 'A 15th-century marble temple famous for its hundreds of carved pillars, about 50 km (around 1.5 hours) away. Combine it with Kumbhalgarh, about 80 km from Jawai.'],
        ['Rajasthan\'s only hill station, known for the Dilwara temples and Nakki Lake, about three hours to the south.', 'Rajasthan\'s only hill station, known for the Dilwara temples and Nakki Lake, about 100 km (2 to 2.5 hours) to the south.'],
        ['Both cities are around three hours away and make natural start and end points for a trip to Jawai.', 'Udaipur is about 2.5 hours away and Jodhpur about 3 to 3.5 hours, so both make natural start and end points for a trip to Jawai.'],
        ['Yes. Ranakpur is about two hours away and Kumbhalgarh a little further, so both fit in a long day trip.', 'Yes. Ranakpur is about 50 km (around 1.5 hours) away and Kumbhalgarh about 80 km, so both fit in a day trip.'],
    ];

    /** 2.13.1: prices in article text follow the "starting from" setting (Settings → Enquiry Form). */
    public const PRICE_FIXES = [
        ['with six guests, a ₹3,500 jeep works out at under ₹600 each.', 'with six guests, a {price} jeep works out at about {price_each} each.'],
        ['₹3,500', '{price}'],
    ];

    /** 2.11.8: search titles aimed at "Jawai safari" (titles and descriptions only; page text is unchanged). */
    public const SEO_FIXES = [
        // 2.18.0: article titles shortened to about 60 characters so Google does not cut them off.
        ["Flights to Jawai: Nearest Airport (Udaipur, Jodhpur) & Drive Times", "Flights to Jawai: Nearest Airport & Drive Times"],
        ["Rajasthan Road Trip with Jawai: Udaipur, Ranakpur, Jodhpur Route", "Rajasthan Road Trip with Jawai: Udaipur to Jodhpur Route"],
        ["Jawai Leopard Sighting Chances: Best Time & How to Improve Odds", "Jawai Leopard Sighting Chances: Best Time & Tips"],
        ["Jawai Conservation: Leopards, Rabari Community & Responsible Tourism", "Jawai Conservation: Leopards, Rabari & Responsible Tourism"],
        ["Private Leopard Photo Safari in Rajasthan (Jawai) | Photography Tours", "Private Leopard Photo Safari in Rajasthan (Jawai)"],
        ["Jawai in December & New Year: Weather, Crowds & Safari Planning", "Jawai in December & New Year: Weather, Crowds & Safari"],
        ["Jawai Safari Booking Online: Dates, Timings & Price from {price}", "Jawai Safari Booking Online: Dates, Timings, from {price}"],
        ["Private vs Shared Jawai Safari: Which 4x4 Gypsy Option Is Better?", "Private vs Shared Jawai Safari: Which 4x4 Option Is Better?"],
        ["Jawai for Solo Travellers: Getting There, Safety & Shared Safaris", "Jawai for Solo Travellers: Getting There, Safety & Cost"],
        ["Jawai Family Trip Itinerary: Safari Plan for Kids & Grandparents", "Jawai Family Trip Itinerary: Safari Plan for Kids & Elders"],
        ["Jawai Safari Tips for Beginners: 10 Things to Know Before You Go", "Jawai Safari Tips for Beginners: 10 Things to Know"],
        ["Jawai Winter Packing List: What to Wear on a Cold Morning Safari", "Jawai Winter Packing List: What to Wear on a Cold Safari"],
        ["Jawai to Delhi & Mumbai: Return Journey by Flight, Train or Road", "Jawai to Delhi & Mumbai: Return by Flight, Train or Road"],
        ["Jawai Birdwatching Checklist: Flamingos, Pelicans, Raptors & More", "Jawai Birdwatching Checklist: Flamingos, Pelicans & More"],
        ["Jawai Leopard Behaviour: Resting, Hunting & Living Near Villages", "Jawai Leopard Behaviour: Resting, Hunting & Village Life"],
        ["Join expert local trackers for morning (6–9 AM) and evening (4–7 PM) Jawai leopard safaris in private open 4x4 gypsies across Bera's granite hills.", "Jawai leopard safari from {price} per jeep: morning (6–9 AM) and evening (4–7 PM) drives with expert local trackers in private open 4x4 gypsies in Bera."],
        ["Bera Leopard Safari Booking | Private & Shared 4x4", "Jawai Leopard Safari | Morning & Evening 4x4 in Bera"],
        ["Bera Leopard Safari Booking | Private 4x4 Gypsy", "Jawai Leopard Safari | Morning & Evening 4x4 in Bera"],
        ["Rajasthan Wildlife Safari | Leopards, Bears & Birds", "Jawai Wildlife Safari | Leopards, Sloth Bears & Birds"],
    ];

    /** 2.11.4: private gypsies only by default (shared can be switched on in Settings → Enquiry Form). */
    public const PRIVATE_FIXES = [
        ["Private or shared 4x4 gypsy, up to 6 guests", "Private open 4x4 gypsy, up to 6 guests"],
        ["Open 4x4 gypsy, private or shared, with an experienced local tracker", "Private open 4x4 gypsy with an experienced local tracker"],
        ["Bera Leopard Safari Booking | Private & Shared 4x4", "Bera Leopard Safari Booking | Private 4x4 Gypsy"],
        ["in private or shared open 4x4 gypsies across Bera", "in private open 4x4 gypsies across Bera"],
    ];

    /** 2.11.2: audit fixes (leopard estimates with honest wording, private or shared jeeps, one season for photography). */
    public const CONTENT_FIXES = [
        ["Published estimates put the population at around 50 to 60 leopards in and around the area.", "Local estimates put the population at around 50 to 70 leopards in the wider Jawai and Bera area; there is no official count for Jawai alone."],
        ["<tr><th>Leopards</th><td>Estimated 50 to 60 in the wider area</td></tr>", "<tr><th>Leopards</th><td>Estimated 50 to 70 in the wider area (no official count)</td></tr>"],
        ["Published estimates usually put the number at around 50 to 60 leopards in the wider Jawai area. Numbers are estimates and change over time.", "Local estimates usually put the number at around 50 to 70 leopards in the wider Jawai and Bera area. There is no official census figure for Jawai alone, and numbers change over time."],
        ["Figures quoted by the forest department and researchers are usually in the range of 50 to 60 leopards for the wider Jawai area.", "Local estimates are usually in the range of 50 to 70 leopards for the wider Jawai and Bera area; there is no official census figure for Jawai alone."],
        ["The Jawai Bandh Leopard Conservation Reserve covers about 20 km²,", "The Jawai Bandh Leopard Conservation Reserve covers about 19.8 km²,"],
        ["Private open 4x4 with an experienced local tracker", "Open 4x4 gypsy, private or shared, with an experienced local tracker"],
        ["November – April", "October – March (best light November – February)"],
    ];

    /** 2.11.1: road distances measured from Bera village (OpenStreetMap routing), replacing older estimates. */
    public const DISTANCE_FIXES = [
        ["about 155 km, or three and a half hours by road. Jodhpur airport is about 175 km to the north. By train, Sumerpur Jawai Bandh station is about 15 km from Bera and Falna about 34 km,", "about 130 km, or two and a half to three hours by road. Jodhpur airport is about 175 km to the north. By train, Sumerpur Jawai Bandh station is about 18 km from Bera and Falna about 37 km,"],
        ["Udaipur (about 155 km, 3.5 hours by road)", "Udaipur (about 130 km, 2.5 to 3 hours by road)"],
        ["Sumerpur Jawai Bandh, JWB (about 15 km)", "Sumerpur Jawai Bandh, JWB (about 18 km)"],
        ["Udaipur Airport is about 155 km away and Sumerpur Jawai Bandh railway station about 15 km.", "Udaipur Airport is about 130 km away and Sumerpur Jawai Bandh railway station about 18 km."],
        ["It is about 155 km from Bera, around three and a half hours by road.", "It is about 130 km from Bera, around two and a half to three hours by road."],
        ["is about 175 km, around four hours.", "is about 175 km, around three and a half hours."],
        ["sits right by the dam, about 15 km from Bera. <strong>Falna</strong> (FA) is about 34 km away.", "sits right by the dam, about 18 km from Bera. <strong>Falna</strong> (FA) is about 37 km away."],
        ["Sumerpur Jawai Bandh station (15 km)</td><td>25 minutes", "Sumerpur Jawai Bandh station (18 km)</td><td>30 minutes"],
        ["Falna station (34 km)</td><td>45 minutes", "Falna station (37 km)</td><td>50 minutes"],
        ["Udaipur city (141 km via Ranakpur)</td><td>3 to 3.5 hours", "Udaipur city (115 km)</td><td>2.5 hours"],
        ["Udaipur Airport (155 km)</td><td>3.5 hours", "Udaipur Airport (130 km)</td><td>2.5 to 3 hours"],
        ["Jodhpur Airport (175 km)</td><td>4 hours", "Jodhpur Airport (175 km)</td><td>3.5 hours"],
        ["about 155 km or three and a half hours by road. Jodhpur Airport is about 175 km away.", "about 130 km or two and a half to three hours by road. Jodhpur Airport is about 175 km away."],
        ["about 15 km from Bera. Falna, about 34 km away, has more express trains.", "about 18 km from Bera. Falna, about 37 km away, has more express trains."],
        ["About 141 km via Ranakpur, three to three and a half hours by car. Udaipur airport is about 155 km away.", "About 115 km, around two and a half hours by car. Udaipur airport is about 130 km away."],
        ["Jodhpur airport is about 175 km away, around four hours by car.", "Jodhpur airport is about 175 km away, around three and a half hours by car."],
        ["Udaipur Airport is about 155 km (3.5 hours by road) and Jodhpur Airport about 175 km (4 hours). The nearest railway station, Sumerpur Jawai Bandh, is about 15 km away, and Falna about 34 km.", "Udaipur Airport is about 130 km (2.5 to 3 hours by road) and Jodhpur Airport about 175 km (3.5 hours). The nearest railway station, Sumerpur Jawai Bandh, is about 18 km away, and Falna about 37 km."],
    ];

    /**
     * 2.4: the business offers safaris only (no stays, transfers or multi-day journeys).
     * Saved settings that still hold the old stay/transfer wording go back to the new defaults,
     * and menu links to the retired journeys section are removed.
     */
    private static function safariOnlyUpgrade(): void
    {
        $old = [
            'form_interests' => ['Family Journey', 'Rabari Cultural Walk'],
            'hero_cta_primary' => ['Plan your trip'],
            'hero_subtitle' => ["we'll plan the rest", 'Private and shared open 4x4'],
            'ticker_items' => ['Rabari village walks'],
            'coexist_body' => ['We arrange visits'],
            'coexist_link' => ['/experiences/rabari-culture/'],
            'booking_intro' => ['a date and a drive time'],
            'coexist_kicker' => ['The Rabari'],
            'cta_body' => ['with options and prices'],
            'tpl_admin_subject' => ['journey enquiry'],
            'tpl_admin_body' => ['journey enquiry'],
            'tpl_guest_body' => ['tailored proposal'],
            'announcement_link' => ['/plan-your-journey/'],
            'color_accent' => ['#B8822B'],
            'color_accent_hover' => ['#9E6B1D'],
            'color_dark' => ['#121416'],
            // 2.11.1: map distances and the map's centre now measured from Bera village
            'distances_items' => ['155 km | 3.5 hrs | 24.6177'],
            'latitude' => ['25.1055'],
            // 2.11.2: one set of drive times everywhere; honest leopard estimate
            'booking_details' => ['15:30 to 18:30'],
            'stats' => ['50–60 | Leopards estimated in the reserve'],
            // 2.11.4: wording for private gypsies only
            'longitude' => ['73.1722'],
            // 2.10.1: report's homepage title and description replace the earlier defaults
            'seo_home_title' => ['Private Safaris in Jawai, Rajasthan', 'Private Expeditions | Captains of Jawai', 'Jawai Leopard Safari | Captains of Jawai, Bera'],
            'seo_home_description' => ['Private leopard safaris in Jawai', 'Private 4x4 leopard tracking across', 'Book private 4x4 Jawai leopard safaris in Bera', 'Book private & shared 4x4', 'Jawai safari with local trackers: private open 4x4'],
        ];
        foreach ($old as $key => $needles) {
            $v = (string) DB::val('SELECT svalue FROM settings WHERE skey = ?', [$key]);
            foreach ($needles as $n) {
                if ($v !== '' && str_contains($v, $n)) {
                    DB::delete('settings', 'skey = ?', [$key]);
                    break;
                }
            }
        }
        foreach (['form_interests', 'form_drive_times', 'form_drives', 'journal_enabled', 'journal_heading', 'img_journal', 'team_enabled', 'team_kicker', 'team_heading', 'team_body', 'values_items', 'values_images', 'form_accommodation', 'form_transfers', 'form_nights', 'journeys_enabled', 'journeys_heading', 'img_journeys'] as $key) {
            DB::delete('settings', 'skey = ?', [$key]);
        }
        // 2.11.4: drop the "Shared gypsy safari" booking type from a saved list (other types are kept).
        $types = (string) DB::val('SELECT svalue FROM settings WHERE skey = ?', ['booking_types']);
        if ($types !== '' && stripos($types, 'Shared gypsy safari') !== false) {
            $keep = array_filter(preg_split('/\R/', $types), fn ($l) => stripos($l, 'Shared gypsy safari') !== 0);
            Settings::set('booking_types', implode("\n", $keep));
        }
        foreach (self::GUIDE_FIXES as [$from, $to]) {
            // Skip rows that already have the new text (some fixes append to the old text).
            $same = 0;
            while ($same < min(strlen($from), strlen($to)) && $from[$same] === $to[$same]) {
                $same++;
            }
            $marker = '%' . mb_substr(mb_strcut($to, $same), 0, 60) . '%';
            foreach (['body', 'faq', 'meta_title', 'meta_description'] as $col) {
                DB::q("UPDATE pages SET $col = REPLACE($col, ?, ?) WHERE $col NOT LIKE ?", [$from, $to, $marker]);
            }
        }
        foreach (self::PRICE_FIXES as [$from, $to]) {
            foreach (['title', 'intro', 'body', 'faq', 'meta_title', 'meta_description'] as $col) {
                DB::q("UPDATE pages SET $col = REPLACE($col, ?, ?)", [$from, $to]);
            }
        }
        // 2.13.1: new starting price ₹3,999 (only replaces the old saved ₹3,500, once).
        if (!is_file(STORAGE_PATH . '/.price-3999-v1')) {
            if (trim((string) DB::val('SELECT svalue FROM settings WHERE skey = ?', ['price_from'])) === '3500') {
                Settings::set('price_from', '3999');
            }
            @file_put_contents(STORAGE_PATH . '/.price-3999-v1', date('c'));
        }
        // 2.22.0: the owner asked to undo the 2.21.0 changes (safari prices, offer banner, timings and "Jawai Safari" titles).
        // The code is back to 2.20.0; this puts the saved settings and titles back once. The blogs are not touched.
        if (!is_file(STORAGE_PATH . '/.revert-2210-v1')) {
            Settings::set('price_from', '3999');
            DB::q('DELETE FROM settings WHERE skey IN (?,?,?,?,?,?,?,?,?)', ['price_morning', 'price_evening', 'safari_timing_morning', 'safari_timing_evening', 'meeting_point', 'offer_enabled', 'offer_title', 'offer_text', 'offer_until']);
            $types = (string) DB::val('SELECT svalue FROM settings WHERE skey = ?', ['booking_types']);
            if (trim($types) !== '') {
                Settings::set('booking_types', preg_replace('/ \| From ₹(?:4,500|5,000) per jeep/u', ' |', $types));
            }
            if (trim((string) DB::val('SELECT svalue FROM settings WHERE skey = ?', ['hero_title'])) === 'Jawai Safari: Private Leopard Safaris') {
                Settings::set('hero_title', 'Private leopard safaris in Jawai');
            }
            foreach ([
                ['Jawai Safari: Leopard Safari, Morning & Evening 4x4', 'Jawai Leopard Safari | Morning & Evening 4x4 in Bera'],
                ['Jawai Safari: Dam Birdwatching & Crocodile Drive', 'Jawai Dam Bird Watching & Mugger Crocodile Safari'],
                ['Jawai Safari: Private 4x4 Naturalist Expedition', 'Private 4x4 Safari in Jawai | Bespoke Naturalist Expedition'],
                ['Jawai Safari: Wildlife Photography on Granite', 'Jawai Wildlife Photography Safari | Leopards on Granite'],
            ] as [$from, $to]) {
                DB::q('UPDATE safaris SET meta_title = ? WHERE meta_title = ?', [$to, $from]);
            }
            foreach ([
                ['Jawai Safari Team | About Captains of Jawai', 'About Captains of Jawai | Masters of the Granite Sanctuary'],
                ['Jawai Safari Guide: Leopards, Dam & Travel in Rajasthan', 'Jawai, Rajasthan: Leopards, Jawai Dam & Travel Guide'],
            ] as [$from, $to]) {
                DB::q('UPDATE pages SET meta_title = ? WHERE meta_title = ?', [$to, $from]);
            }
            @file_put_contents(STORAGE_PATH . '/.revert-2210-v1', date('c'));
        }
        // 2.17.0: the owner asked for every team notification (enquiries, contact messages, review alerts) to also reach this
        // address. Added once to the notification recipients; it can be edited or removed later in Settings → Email & SMTP.
        // SMTP server settings are not touched, and guest auto-replies are not copied.
        if (!is_file(STORAGE_PATH . '/.notify-also-v1')) {
            $also = 'solankibhavesh388@gmail.com';
            foreach (['notify_recipients', 'contact_recipients'] as $key) {
                $cur = trim((string) DB::val('SELECT svalue FROM settings WHERE skey = ?', [$key]));
                if ($key === 'contact_recipients' && $cur === '') {
                    continue; // empty means "use the safari enquiry recipients", which already include it
                }
                $list = emails_list($cur);
                if (!in_array($also, array_map('strtolower', $list), true)) {
                    Settings::set($key, implode(', ', array_merge($list, [$also])));
                }
            }
            @file_put_contents(STORAGE_PATH . '/.notify-also-v1', date('c'));
        }
        // 2.26.0: the owner asked for no prices anywhere on the website (once; a price entered later is kept).
        if (!is_file(STORAGE_PATH . '/.no-price-v1')) {
            Settings::set('price_from', '');
            @file_put_contents(STORAGE_PATH . '/.no-price-v1', date('c'));
        }
        // 2.25.0: "Guest reviews" link in the footer, before "Write a review" (added once).
        if (!is_file(STORAGE_PATH . '/.reviews-page-v1')) {
            if (!DB::val("SELECT id FROM menu_items WHERE url = '/reviews/'")) {
                $w = DB::one("SELECT location, sort_order FROM menu_items WHERE url IN ('/review/', '/write-a-review/') AND location LIKE 'footer%'");
                $loc = $w['location'] ?? 'footer2';
                $sort = $w ? (int) $w['sort_order'] : 1 + (int) DB::val('SELECT MAX(sort_order) FROM menu_items WHERE location = ?', [$loc]);
                DB::q('UPDATE menu_items SET sort_order = sort_order + 1 WHERE location = ? AND sort_order >= ?', [$loc, $sort]);
                DB::insert('menu_items', ['location' => $loc, 'label' => 'Guest reviews', 'url' => '/reviews/', 'parent_id' => null, 'sort_order' => $sort, 'is_active' => 1, 'new_tab' => 0]);
            }
            DB::q("UPDATE menu_items SET url = '/write-a-review/' WHERE url = '/review/'");
            @file_put_contents(STORAGE_PATH . '/.reviews-page-v1', date('c'));
        }
        // 2.24.0: longer versions of the most searched guides, plus corrections (Ranakpur hours, no shared jeeps).
        if (!is_file(STORAGE_PATH . '/.articles-more-v1')) {
            ArticlesMore::apply();
            @file_put_contents(STORAGE_PATH . '/.articles-more-v1', date('c'));
        }
        // 2.23.0: safari cards still said "Private or shared"; the starting price replaces "confirmed when you enquire".
        if (!is_file(STORAGE_PATH . '/.enquiry-2230-v1')) {
            if (!Settings::bool('vehicle_shared_enabled')) {
                DB::q('UPDATE safaris SET group_size = REPLACE(group_size, ?, ?)', ['Private or shared 4x4 gypsy', 'Private open 4x4 gypsy']);
            }
            $details = (string) DB::val('SELECT svalue FROM settings WHERE skey = ?', ['booking_details']);
            if (str_contains($details, 'Price | Per vehicle, confirmed when you enquire')) {
                Settings::set('booking_details', str_replace('Price | Per vehicle, confirmed when you enquire', 'Price | From {price} per jeep, confirmed when you enquire', $details));
            }
            @file_put_contents(STORAGE_PATH . '/.enquiry-2230-v1', date('c'));
        }
        // 2.13.1: "Write a review" link in the footer (added once; the owner can move or remove it in Navigation menus).
        if (!is_file(STORAGE_PATH . '/.footer-review-v1')) {
            if (!DB::val("SELECT id FROM menu_items WHERE url IN ('/review/', '/write-a-review/') AND location LIKE 'footer%'")) {
                $sort = (int) DB::val("SELECT MAX(sort_order) FROM menu_items WHERE location = 'footer2'");
                DB::insert('menu_items', ['location' => 'footer2', 'label' => 'Write a review', 'url' => '/review/', 'parent_id' => null, 'sort_order' => $sort + 1, 'is_active' => 1, 'new_tab' => 0]);
            }
            @file_put_contents(STORAGE_PATH . '/.footer-review-v1', date('c'));
        }
        // 2.11.5: clear the old email (SMTP) sending log once; email settings are not touched.
        if (!is_file(STORAGE_PATH . '/.email-log-cleared-v1')) {
            DB::q('DELETE FROM email_log');
            @file_put_contents(STORAGE_PATH . '/.email-log-cleared-v1', date('c'));
        }
        // 2.11.3: the new square favicon pack replaces any earlier uploaded (round) favicon, once.
        if (!is_file(STORAGE_PATH . '/.favicon-pack-v2')) {
            DB::delete('settings', 'skey = ?', ['favicon_image']);
            @file_put_contents(STORAGE_PATH . '/.favicon-pack-v2', date('c'));
        }
        foreach ([...self::PRIVATE_FIXES, ...self::SEO_FIXES] as [$from, $to]) {
            foreach (['meta_title', 'meta_description'] as $col) {
                DB::q("UPDATE pages SET $col = REPLACE($col, ?, ?)", [$from, $to]);
                DB::q("UPDATE safaris SET $col = REPLACE($col, ?, ?)", [$from, $to]);
            }
        }
        foreach ([...self::DISTANCE_FIXES, ...self::CONTENT_FIXES, ...self::PRIVATE_FIXES] as [$from, $to]) {
            foreach (['intro', 'body', 'faq', 'meta_description'] as $col) {
                DB::q("UPDATE pages SET $col = REPLACE($col, ?, ?)", [$from, $to]);
            }
            foreach (['excerpt', 'body', 'highlights', 'best_season', 'timing', 'meta_description'] as $col) {
                DB::q("UPDATE safaris SET $col = REPLACE($col, ?, ?)", [$from, $to]);
            }
            DB::q('UPDATE faqs SET answer = REPLACE(answer, ?, ?)', [$from, $to]);
        }
        DB::delete('menu_items', "url LIKE '/journeys/%'");
        DB::q("UPDATE menu_items SET url = '/book-a-safari/' WHERE url = '/plan-your-journey/'");
        DB::q("UPDATE menu_items SET label = 'Our story' WHERE label = 'Our Story & Captains'");
        DB::delete('menu_items', "url = '/journal/' OR url LIKE '/journal/%'"); // journal removed
        // 2.9: no "starting template" note on the public legal pages.
        DB::q("UPDATE pages SET body = REPLACE(body, ?, '')", ['<p><em>This page is a starting template. Please review it with your legal adviser and update it in Admin → Pages before launch.</em></p>']);
        // 2.10: photo credits live on their own page, linked from the footer (CC BY / BY-SA attribution).
        if (!DB::val("SELECT COUNT(*) FROM menu_items WHERE url = '/photo-credits/'")) {
            DB::insert('menu_items', ['location' => 'legal', 'label' => 'Photo credits', 'url' => '/photo-credits/', 'parent_id' => null, 'sort_order' => 4, 'is_active' => 1, 'new_tab' => 0]);
        }
        // 2.9: tidy navigation. If the menus are still the old defaults (they link to /experiences/), rebuild them.
        if ((int) DB::val("SELECT COUNT(*) FROM menu_items WHERE url LIKE '/experiences/%' AND location IN ('header', 'footer')")) {
            DB::q("DELETE FROM menu_items");
            Seeder::menus();
            JawaiGuide::ensure();
            Articles::ensure();
        }
        Settings::flush();
    }

    private static function migrateIfUpdated(): void
    {
        if (Settings::get('schema_version') === APP_VERSION) {
            return;
        }
        try {
            self::upgradeNow();
        } catch (\Throwable $e) {
            error_log('Auto-migration failed: ' . $e->getMessage());
        }
    }

    /** Run every upgrade step now (also used by private/cli/apply-update.php). */
    public static function upgradeNow(): void
    {
        Schema::create(DB::pdo());
        JawaiGuide::ensure(); // add new guide pages to existing sites
        Articles::ensure(); // travel articles (routes, booking, price…)
        self::safariOnlyUpgrade();
        Demo::assignImages(); // register new built-in photos and fill any empty image slots
        Settings::set('schema_version', APP_VERSION);
    }

    private static function applyRedirects(string $path): void
    {
        // Legacy URLs from the previous site.
        $legacy = ['/about.php' => '/about/', '/contact.php' => '/contact/', '/index.php' => '/', '/sitemap.php' => '/sitemap.xml'];
        if (isset($legacy[$path])) {
            redirect($legacy[$path], 301);
        }
        try {
            $candidates = [$path, $path . '/', rtrim($path, '/')];
            $row = DB::one('SELECT id, to_url, code FROM redirects WHERE from_path IN (?, ?, ?) LIMIT 1', $candidates);
            if ($row) {
                DB::q('UPDATE redirects SET hits = COALESCE(hits, 0) + 1 WHERE id = ?', [$row['id']]);
                redirect($row['to_url'], in_array((int) $row['code'], [301, 302, 307, 308], true) ? (int) $row['code'] : 301);
            }
        } catch (\Throwable) {
        }
    }
}
