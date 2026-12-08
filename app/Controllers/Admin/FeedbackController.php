<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use App\Repositories\FeedbackRepository;

final class FeedbackController
{
    private function repo(): FeedbackRepository
    {
        return new FeedbackRepository(Database::connection());
    }

    public function index(): string
    {
        return View::render('admin/feedback/index', [
            'title' => 'Feedback - SB Admin',
            'feedback' => $this->repo()->all(),
        ], 'admin');
    }

    public function delete(string $id): never
    {
        $this->repo()->delete((int) $id);
        flash('success', 'Feedback deleted.');
        redirect('/admin/feedback');
    }
}
