<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\DB;
use App\Core\Mailer;
use App\Core\Settings;

/** Public form endpoints (AJAX, JSON responses; graceful non-JS fallback via redirect). */
final class ApiController
{
    /** Booking type sent by the short enquiry form on articles, where no safari is chosen. */
    public const UNDECIDED = 'Not decided yet';

    /** A fresh form token, so a form left open longer than the session can still be sent. */
    public function token(): never
    {
        header('Cache-Control: no-store, private');
        json_out(['token' => Csrf::token()]);
    }

    /** Counts a tap on a WhatsApp, call or email link (shown in /pk-insights). */
    public function click(): never
    {
        \App\Core\Insights::click(str_input('kind', 20), str_input('path', 250));
        http_response_code(204);
        exit;
    }

    public function enquiry(): void
    {
        $this->guard();
        $errors = [];
        $name = str_input('full_name', 100);
        $email = strtolower(str_input('email', 150));
        $phone = str_input('phone', 40);
        if (mb_strlen($name) < 2) {
            $errors['full_name'] = 'Please tell us your name.';
        }
        // The phone / WhatsApp number is enough to reply; an email is optional, but must be valid if given.
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please check the email address, or leave it empty.';
        }
        if ($phone === '' || !preg_match('/^[+\d][\d\s().-]{5,}$/', $phone)) {
            $errors['phone'] = 'Please provide a valid phone / WhatsApp number with country code.';
        }
        // Booking type: one of the types in Settings → Enquiry Form, or a published safari's name.
        $allowed = array_merge(
            array_map(fn ($l) => trim(explode('|', $l, 2)[0]), Settings::lines('booking_types')),
            [self::UNDECIDED],
            array_column(DB::all("SELECT title FROM safaris WHERE status = 'published'"), 'title')
        );
        $picked = array_merge([str_input('booking_type', 150)], (array) input('interests', []));
        $interests = array_values(array_unique(array_intersect($picked, $allowed)));
        if (!$interests) {
            $errors['booking_type'] = 'Please choose a safari.';
        }
        $date = str_input('travel_date', 20);
        $window = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? date('D j M Y', strtotime($date)) : trim(str_input('travel_month', 60) . ' ' . str_input('travel_dates', 100));
        if ($window === '') {
            $window = 'Date not chosen yet';
        }
        if ($errors) {
            $this->fail($errors);
        }

        $data = [
            'type' => 'journey',
            'full_name' => $name, 'email' => $email, 'phone' => $phone,
            'country' => str_input('country', 80) ?: 'India',
            'interests' => implode(', ', $interests),
            'travel_window' => $window,
            'adults' => max(1, min(50, (int) input('adults', 2))),
            'children' => max(0, min(30, (int) input('children', 0))),
            'private_vehicle' => in_array($v = str_input('vehicle', 40), ['Private gypsy', 'Shared gypsy'], true) ? $v : (input('private_vehicle') ? 'Private gypsy' : 'No preference'),
            'message' => str_input('message', 3000),
        ];
        $this->done($this->store($data), 'journey');
    }

    public function contact(): void
    {
        $this->guard();
        $errors = [];
        $name = str_input('full_name', 100);
        $email = strtolower(str_input('email', 150));
        $phone = str_input('phone', 40);
        $message = str_input('message', 3000);
        $topic = str_input('topic', 80);
        if (mb_strlen($name) < 2) {
            $errors['full_name'] = 'Please tell us your name.';
        }
        // Either an email or a phone / WhatsApp number is enough to reply.
        if ($email === '' && $phone === '') {
            $errors['email'] = 'Please give an email or a phone / WhatsApp number so we can reply.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please check the email address.';
        }
        if ($phone !== '' && !preg_match('/^[+\d][\d\s().-]{5,}$/', $phone)) {
            $errors['phone'] = 'Please check the phone number.';
        }
        if (mb_strlen($message) < 5) {
            $errors['message'] = 'Please write a short message.';
        }
        if ($errors) {
            $this->fail($errors);
        }
        $id = $this->store([
            'type' => 'contact', 'full_name' => $name, 'email' => $email,
            'phone' => $phone, 'country' => str_input('country', 80),
            'interests' => $topic, 'message' => $message,
        ]);
        $this->done($id, 'contact');
    }

    /** A guest review from /write-a-review/: saved as "pending" and shown only after approval. */
    public function review(): void
    {
        if (!Csrf::valid()) {
            $this->fail(['_form' => 'Your session expired. Please refresh the page and try again.'], 419);
        }
        $started = (int) input('_ts', 0);
        if (str_input('website') !== '' || ($started > 0 && time() - $started < 4)) {
            $this->reviewDone(); // pretend success to bots
        }
        $recent = (int) DB::val('SELECT COUNT(*) FROM testimonials WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 3600)]);
        if ($recent >= 3) {
            $this->fail(['_form' => 'Thank you, we have already received your review. Please try again later if you want to send another.'], 429);
        }
        $name = str_input('full_name', 80);
        $email = strtolower(str_input('email', 150));
        $rating = (int) input('rating', 0);
        $text = trim(str_input('review', 2000));
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors['full_name'] = 'Please tell us your name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address (it is never shown).';
        }
        if ($rating < 1 || $rating > 5) {
            $errors['rating'] = 'Please choose a star rating.';
        }
        if (mb_strlen($text) < 20) {
            $errors['review'] = 'Please write a few words about your safari (at least 20 characters).';
        }
        if (!input('consent')) {
            $errors['consent'] = 'Please confirm this is your own honest experience.';
        }
        if ($errors) {
            $this->fail($errors);
        }
        $id = DB::insert('testimonials', [
            'author' => $name, 'origin' => str_input('origin', 80), 'quote' => $text, 'source' => 'Website',
            'rating' => $rating, 'email' => $email, 'visit' => str_input('visit', 60), 'ip' => client_ip(),
            'status' => 'pending', 'sort_order' => 0, 'created_at' => now(),
        ]);
        $team = emails_list(setting('notify_recipients')) ?: emails_list(setting('contact_email'));
        if ($team) {
            $body = "A guest has written a review. It is waiting for your approval and is not on the website yet.\n\n"
                . "Name: $name\nStars: " . str_repeat('★', $rating) . " ($rating/5)\n"
                . (str_input('origin', 80) !== '' ? 'From: ' . str_input('origin', 80) . "\n" : '')
                . "Review: $text\n\nApprove or hide it in the CRM: " . abs_url('/pk-crm/reviews');
            try {
                Mailer::send($team, 'New guest review from ' . $name . ' (' . $rating . '★): awaiting approval', $body, ['reply_to' => $email, 'reply_name' => $name, 'context' => 'review']);
            } catch (\Throwable $e) {
                error_log('Review notification: ' . $e->getMessage());
            }
        }
        $this->reviewDone();
    }

    private function reviewDone(): never
    {
        $title = 'Thank you for your review!';
        $message = 'It will appear on our website after a quick check. We are glad you joined us in Jawai.';
        if ($this->wantsJson()) {
            json_out(['success' => true, 'title' => $title, 'message' => $message], 201);
        }
        flash('success', $title . ' ' . $message);
        redirect('/write-a-review/');
    }

    /** CSRF, honeypot, minimum fill time and per-IP rate limit. */
    private function guard(): void
    {
        if (!Csrf::valid()) {
            $this->fail(['_form' => 'Your session expired. Please refresh the page and try again.'], 419);
        }
        // Honeypot field must stay empty; form must take at least 3 seconds to fill.
        $started = (int) input('_ts', 0);
        if (str_input('website') !== '' || ($started > 0 && time() - $started < 3)) {
            $this->done(0); // pretend success to bots
        }
        $limit = max(1, (int) setting('form_rate_limit', 5));
        $recent = (int) DB::val('SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 3600)]);
        if ($recent >= $limit) {
            $this->fail(['_form' => 'We have received several messages from you already. Please wait a little or contact us directly.'], 429);
        }
    }

    private function store(array $data): int
    {
        $ref = parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH) ?: '';
        $now = now();
        $id = DB::insert('enquiries', $data + [
            'code' => 'TMP',
            'source_page' => mb_substr(str_input('source_page', 200) ?: $ref, 0, 250),
            'utm_source' => str_input('utm_source', 100), 'utm_medium' => str_input('utm_medium', 100), 'utm_campaign' => str_input('utm_campaign', 100),
            'ip' => client_ip(), 'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250),
            'status' => 'new', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $code = 'COJ-' . date('Y') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
        DB::update('enquiries', ['code' => $code], 'id = ?', [$id]);
        return $id;
    }

    /** Send team notification + guest confirmation using admin-configured templates and recipients. */
    public static function notify(int $id, string $type): void
    {
        $e = DB::one('SELECT * FROM enquiries WHERE id = ?', [$id]);
        if (!$e) {
            return;
        }
        $vars = self::vars($e);
        $journey = $type === 'journey';
        $team = $journey ? emails_list(setting('notify_recipients')) : (emails_list(setting('contact_recipients')) ?: emails_list(setting('notify_recipients')));
        if (!$team) {
            $team = emails_list(setting('contact_email'));
        }
        $prefix = $journey ? 'tpl_admin' : 'tpl_contact_admin';
        Mailer::send($team, Mailer::fill((string) setting("{$prefix}_subject"), $vars), Mailer::fill((string) setting("{$prefix}_body"), $vars), [
            'cc' => $journey ? emails_list(setting('notify_cc')) : [],
            'bcc' => $journey ? emails_list(setting('notify_bcc')) : [],
            'reply_to' => $e['email'], 'reply_name' => $e['full_name'], 'context' => $type . '_admin',
        ]);
        if ($e['email'] && Settings::bool('autoreply_enabled')) {
            $gp = $journey ? 'tpl_guest' : 'tpl_contact_guest';
            Mailer::send([$e['email']], Mailer::fill((string) setting("{$gp}_subject"), $vars), Mailer::fill((string) setting("{$gp}_body"), $vars), [
                'reply_to' => (string) setting('mail_reply_to'), 'context' => $type . '_guest',
            ]);
        }
    }

    public static function vars(array $e): array
    {
        $party = (int) $e['adults'] . ' adult(s)' . ((int) $e['children'] ? ', ' . (int) $e['children'] . ' child(ren)' : '');
        $rows = array_filter([
            'Reference' => $e['code'], 'Name' => $e['full_name'], 'Email' => $e['email'], 'Phone / WhatsApp' => $e['phone'],
            'Country' => $e['country'], 'Booking' => $e['interests'], 'Date' => $e['travel_window'],
            'Drive time' => $e['drive_time'] ?? '', 'Drives' => $e['drives'] ?? '',
            'Party' => $e['type'] === 'journey' ? $party : '', 'Vehicle' => $e['type'] === 'journey' ? $e['private_vehicle'] : '',
            'Message' => $e['message'],
        ], fn ($v) => $v !== null && $v !== '');
        $details = implode("\n", array_map(fn ($k, $v) => "$k: $v", array_keys($rows), $rows));
        return [
            'name' => $e['full_name'], 'first_name' => explode(' ', trim((string) $e['full_name']))[0], 'code' => $e['code'],
            'email' => $e['email'], 'phone' => $e['phone'], 'country' => $e['country'], 'travel_window' => $e['travel_window'],
            'interests' => $e['interests'], 'party' => $party, 'drive_time' => $e['drive_time'] ?? '', 'drives' => $e['drives'] ?? '', 'message' => $e['message'],
            'details' => $details, 'admin_link' => abs_url(admin_url('enquiries/' . $e['id'])),
        ];
    }

    private function wantsJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    private function fail(array $errors, int $code = 422): never
    {
        if ($this->wantsJson()) {
            json_out(['success' => false, 'errors' => $errors, 'message' => $errors['_form'] ?? 'Please check the highlighted fields.'], $code);
        }
        \App\Core\Session::keepInput($_POST);
        flash('error', implode(' ', $errors));
        back('/plan-your-journey/');
    }

    /** Respond to the visitor, then send notification emails (after the response when PHP-FPM allows). */
    private function done(int $id, string $type = ''): never
    {
        $code = $id ? DB::val('SELECT code FROM enquiries WHERE id = ?', [$id]) : 'COJ-' . date('Y') . '-0000';
        // The saved message mentions an email; without an address the reply comes by phone or WhatsApp.
        $message = str_input('email') !== '' ? (string) setting('form_success_message') : "We'll reply personally by phone or WhatsApp, usually within 12 hours.";
        $canDetach = function_exists('fastcgi_finish_request');
        if ($id && $type !== '' && !$canDetach) {
            self::notify($id, $type);
        }
        if ($this->wantsJson()) {
            http_response_code(201);
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            echo json_encode(['success' => true, 'code' => $code, 'title' => setting('form_success_title'), 'message' => $message], JSON_UNESCAPED_UNICODE);
        } else {
            flash('success', setting('form_success_title') . ' ' . $message . ' Reference: ' . $code);
            $ref = $_SERVER['HTTP_REFERER'] ?? '/';
            header('Location: ' . (parse_url($ref, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? null) ? $ref : '/'), true, 302);
        }
        if ($id && $type !== '' && $canDetach) {
            session_write_close();
            fastcgi_finish_request();
            ignore_user_abort(true);
            self::notify($id, $type);
        }
        exit;
    }
}
