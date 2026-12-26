<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Guest reviews (table "testimonials"): totals for the public pages, the email to the team and the signed
 * approve / hide links in that email. Reviews are shown only after someone on the team approves them.
 */
final class Reviews
{
    public const SOURCES = ['Website', 'WhatsApp', 'Google', 'TripAdvisor', 'Email', 'In person'];
    private const LINK_DAYS = 90;

    /** @return array{total:int,rated:int,average:float,stars:array<int,int>} published reviews only */
    public static function stats(): array
    {
        $stars = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $total = $rated = $sum = 0;
        foreach (DB::all("SELECT rating, COUNT(*) AS n FROM testimonials WHERE status = 'published' GROUP BY rating") as $r) {
            $n = (int) $r['n'];
            $total += $n;
            if (isset($stars[(int) $r['rating']])) {
                $stars[(int) $r['rating']] += $n;
                $rated += $n;
                $sum += $n * (int) $r['rating'];
            }
        }
        return ['total' => $total, 'rated' => $rated, 'average' => $rated ? round($sum / $rated, 1) : 0.0, 'stars' => $stars];
    }

    /** Email the people who get booking requests, with one-tap approve and hide buttons. */
    public static function notifyTeam(int $id): void
    {
        $r = DB::one('SELECT * FROM testimonials WHERE id = ?', [$id]);
        $team = emails_list(setting('notify_recipients')) ?: emails_list(setting('contact_email'));
        if (!$r || !$team) {
            return;
        }
        $n = (int) $r['rating'];
        $rows = array_filter([
            'Name' => $r['author'], 'Location' => $r['origin'], 'Rating' => str_repeat('★', $n) . str_repeat('☆', 5 - $n) . " ($n out of 5)",
            'Safari' => $r['visit'], 'Email' => $r['email'],
        ], fn ($v) => (string) $v !== '');
        $body = "A guest has written a review. It is not on the website yet: approve it to show it, or hide it.\n\n"
            . implode("\n", array_map(fn ($k, $v) => "$k: $v", array_keys($rows), $rows))
            . "\n\nReview:\n" . $r['quote'];
        // No reply-to: a reply would quote the approve link back to the guest.
        $res = Mailer::send($team, 'New review: ' . $r['author'] . ', ' . $n . ' star' . ($n === 1 ? '' : 's') . ' (waiting for approval)', $body, [
            'cc' => emails_list(setting('notify_cc')), 'bcc' => emails_list(setting('notify_bcc')), 'context' => 'review',
            'buttons' => [
                ['Approve and show', self::actionUrl($id, 'approve'), '#2F6B4A'],
                ['Hide', self::actionUrl($id, 'hide'), '#5E6863'],
                ['Edit or delete', abs_url('/' . Auth::CRM_PATH . '/reviews/' . $id . '/edit'), (string) setting('color_accent')],
            ],
        ]);
        if ($res !== true) {
            error_log('Review notification: ' . $res);
        }
    }

    public static function actionUrl(int $id, string $do): string
    {
        $until = time() + self::LINK_DAYS * 86400;
        return abs_url('/review-approval/') . '?' . http_build_query(['id' => $id, 'do' => $do, 'until' => $until, 'key' => self::sign($id, $until)]);
    }

    public static function validLink(int $id, int $until, string $key): bool
    {
        return $id > 0 && $until > time() && hash_equals(self::sign($id, $until), $key);
    }

    private static function sign(int $id, int $until): string
    {
        $secret = (string) Config::get('app_key', '');
        if ($secret === '') {
            throw new \RuntimeException('app_key missing from config.php');
        }
        return hash_hmac('sha256', "review-approval|$id|$until", $secret);
    }
}
