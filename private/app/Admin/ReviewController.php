<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;
use App\Core\Reviews;

/** Guest reviews (testimonials table): add, edit, approve, hide or delete. Available in the admin and in the CRM. */
final class ReviewController extends BaseController
{
    public const TABS = ['pending' => 'Awaiting approval', 'published' => 'On the website', 'draft' => 'Hidden'];

    public function index(): string
    {
        $this->guard('reviews');
        $counts = [];
        foreach (DB::all('SELECT status, COUNT(*) AS n FROM testimonials GROUP BY status') as $r) {
            $counts[$r['status']] = (int) $r['n'];
        }
        // Open on the reviews that need a decision; when there are none, on the ones guests can see.
        $tab = isset(self::TABS[$_GET['tab'] ?? '']) ? $_GET['tab'] : (empty($counts['pending']) && !empty($counts['published']) ? 'published' : 'pending');
        $q = str_input('q', 80);
        $where = 'status = ?';
        $params = [$tab];
        if ($q !== '') {
            $where = '(author LIKE ? OR origin LIKE ? OR quote LIKE ?)';
            $params = array_fill(0, 3, '%' . $q . '%');
        }
        $rows = DB::all("SELECT * FROM testimonials WHERE $where ORDER BY " . ($tab === 'published' && $q === '' ? 'sort_order, created_at DESC, id DESC' : 'id DESC') . ' LIMIT 300', $params);
        return $this->render('reviews', ['rows' => $rows, 'tab' => $tab, 'q' => $q, 'counts' => $counts, 'stats' => Reviews::stats(), 'title' => 'Reviews']);
    }

    public function create(): string
    {
        $this->guard('reviews', 'edit');
        return $this->form(null, ['status' => 'published', 'rating' => null, 'source' => 'WhatsApp', 'created_at' => now(), 'sort_order' => 0]);
    }

    public function edit(string $id): string
    {
        $this->guard('reviews', 'edit');
        return $this->form((int) $id, $this->find((int) $id));
    }

    public function store(): string
    {
        $this->guard('reviews', 'edit');
        return $this->save(null, []);
    }

    public function update(string $id): string
    {
        $this->guard('reviews', 'edit');
        return $this->save((int) $id, $this->find((int) $id));
    }

    public function act(string $id, string $action): never
    {
        $this->guard('reviews', 'edit');
        $id = (int) $id;
        $row = $this->find($id);
        if ($action === 'approve') {
            DB::update('testimonials', ['status' => 'published', 'updated_at' => now()], 'id = ?', [$id]);
            Audit::log('review_approve', 'testimonials', $id, ['author' => $row['author']]);
            flash('success', 'Review approved: it is now on the website.');
        } elseif ($action === 'hide') {
            DB::update('testimonials', ['status' => 'draft', 'updated_at' => now()], 'id = ?', [$id]);
            Audit::log('review_hide', 'testimonials', $id, ['author' => $row['author']]);
            flash('success', 'Review hidden from the website.');
        } elseif ($action === 'delete' && self::canDelete()) {
            DB::delete('testimonials', 'id = ?', [$id]);
            Audit::log('review_delete', 'testimonials', $id, ['author' => $row['author']]);
            flash('success', 'Review deleted.');
        }
        redirect(admin_url('reviews?tab=' . $row['status']));
    }

    public static function canDelete(): bool
    {
        return in_array(Auth::role(), ['super_admin', 'manager'], true);
    }

    public static function pendingCount(): int
    {
        try {
            return (int) DB::val("SELECT COUNT(*) FROM testimonials WHERE status = 'pending'");
        } catch (\Throwable) {
            return 0;
        }
    }

    private function find(int $id): array
    {
        $row = DB::one('SELECT * FROM testimonials WHERE id = ?', [$id]);
        if (!$row) {
            flash('error', 'That review no longer exists.');
            redirect(admin_url('reviews'));
        }
        return $row;
    }

    private function form(?int $id, array $row, array $errors = []): string
    {
        return $this->render('review-form', ['id' => $id, 'row' => $row, 'errors' => $errors, 'title' => $id ? 'Edit review' : 'Add a review']);
    }

    private function save(?int $id, array $old): string
    {
        $date = str_input('date', 10);
        $data = [
            'author' => str_input('author', 80), 'origin' => str_input('origin', 80), 'quote' => str_input('quote', 3000),
            'rating' => ($n = (int) input('rating', 0)) >= 1 && $n <= 5 ? $n : null,
            'visit' => str_input('visit', 60), 'source' => str_input('source', 60), 'email' => strtolower(str_input('email', 150)),
            'reply' => str_input('reply', 2000), 'sort_order' => (int) input('sort_order', 0),
            'status' => isset(self::TABS[str_input('status', 20)]) ? str_input('status', 20) : 'pending', 'updated_at' => now(),
        ];
        $errors = [];
        if (mb_strlen($data['author']) < 2) {
            $errors['author'] = 'Please enter the guest\'s name.';
        }
        if (mb_strlen($data['quote']) < 5) {
            $errors['quote'] = 'Please enter the review.';
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please check the email address, or leave it empty.';
        }
        $valid = \DateTime::createFromFormat('!Y-m-d', $date);
        if (!$valid || $valid->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            $errors['date'] = 'Please choose a date that is not in the future.';
        } elseif (substr((string) ($old['created_at'] ?? ''), 0, 10) !== $date) {
            $data['created_at'] = $date . ($date === date('Y-m-d') ? date(' H:i:s') : ' 12:00:00');
        }
        if ($errors) {
            http_response_code(422);
            return $this->form($id, ['created_at' => $date] + $data + $old, $errors);
        }
        if ($id) {
            DB::update('testimonials', $data, 'id = ?', [$id]);
        } else {
            $id = DB::insert('testimonials', $data);
        }
        Audit::log($old ? 'review_edit' : 'review_add', 'testimonials', $id, ['author' => $data['author'], 'status' => $data['status']]);
        flash('success', $data['status'] === 'published' ? 'Saved. The review is on the website.' : 'Saved. The review is not on the website.');
        redirect(admin_url('reviews?tab=' . $data['status']));
    }
}
