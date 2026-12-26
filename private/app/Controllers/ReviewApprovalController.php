<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Audit;
use App\Core\DB;
use App\Core\Reviews;
use App\Core\View;

/**
 * Approve or hide a review from the email, without signing in. The link is signed and expires. Opening it only
 * shows the review: email programs open links by themselves to scan them, so the change needs a tap on the page.
 */
final class ReviewApprovalController
{
    public function show(): string
    {
        [$row, $link] = $this->review();
        return View::render('site/review-approval', ['r' => $row, 'link' => $link, 'do' => str_input('do', 10) === 'hide' ? 'hide' : 'approve', 'done' => str_input('done', 10)]);
    }

    public function act(): never
    {
        [$row, $link] = $this->review();
        $do = str_input('action', 10);
        if ($row && in_array($do, ['approve', 'hide'], true)) {
            DB::update('testimonials', ['status' => $do === 'approve' ? 'published' : 'draft', 'updated_at' => now()], 'id = ?', [$row['id']]);
            Audit::log('review_' . $do, 'testimonials', (int) $row['id'], ['author' => $row['author'], 'via' => 'email link']);
            $link['done'] = $do;
        }
        redirect('/review-approval/?' . http_build_query($link), 303);
    }

    /** @return array{0:?array,1:array} the review for a valid link, and the link's own values */
    private function review(): array
    {
        $link = ['id' => (int) input('id', 0), 'until' => (int) input('until', 0), 'key' => str_input('key', 80)];
        if (!Reviews::validLink($link['id'], $link['until'], $link['key'])) {
            http_response_code(403);
            return [null, $link];
        }
        $row = DB::one('SELECT * FROM testimonials WHERE id = ?', [$link['id']]);
        if (!$row) {
            http_response_code(404);
        }
        return [$row, $link];
    }
}
