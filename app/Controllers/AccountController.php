<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Services\FormValidator;

final class AccountController
{
    private const FIELDS = [
        'name' => ['Name', 50],
        'password' => ['Password', 32, false],
        'email' => ['Email', 150],
        'phone_number' => ['Phone Number', 20],
        'address' => ['Address', 200],
    ];

    public function show(): string
    {
        $userId = $this->requireUser();
        return $this->page($userId);
    }

    public function update(): string
    {
        $userId = $this->requireUser();
        $input = [];
        foreach (self::FIELDS as $k => $_) {
            $input[$k] = $k === 'password' ? (string) ($_POST[$k] ?? '') : trim((string) ($_POST[$k] ?? ''));
        }

        $errors = FormValidator::errors($input, self::FIELDS);
        $repo = new UserRepository(Database::connection());
        if ($errors === [] && $repo->nameExists($input['name'], $userId)) {
            $errors[] = 'That username is already taken.';
        }
        if ($errors !== []) {
            foreach ($errors as $msg) {
                flash('error', $msg);
            }
            unset($input['password']);
            $_SESSION['old'] = $input;
            try {
                return $this->page($userId);
            } finally {
                unset($_SESSION['old']);
            }
        }

        $repo->updateProfile($userId, $input);
        $_SESSION['name'] = $input['name'];
        flash('success', 'Your information has been updated.');
        redirect('/account');
    }

    private function requireUser(): int
    {
        $userId = current_user_id();
        if ($userId === null || (new UserRepository(Database::connection()))->find($userId) === null) {
            flash('error', 'Please sign in first.');
            redirect('/login');
        }
        return $userId;
    }

    private function page(int $userId): string
    {
        $db = Database::connection();
        return View::render('site/account', [
            'user' => (new UserRepository($db))->find($userId),
            'orders' => (new OrderRepository($db))->forUser($userId),
        ]);
    }
}
