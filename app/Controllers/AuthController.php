<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\UserRepository;

final class AuthController
{
    private const FIELDS = [
        'name' => ['Name', 50],
        'password' => ['Password', 32],
        'email' => ['Email', 150],
        'phone_number' => ['Phone Number', 20],
        'address' => ['Address', 200],
    ];

    public function showLogin(): string
    {
        return View::render('site/login');
    }

    public function login(): string
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = $name === '' || $password === ''
            ? null
            : (new UserRepository(Database::connection()))->findByCredentials($name, $password);
        if ($user === null) {
            flash('error', 'Wrong username or password.');
            $_SESSION['old'] = ['name' => $name];
            try {
                return View::render('site/login');
            } finally {
                unset($_SESSION['old']);
            }
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['name'] = (string) $user['name'];
        redirect((int) $user['role_id'] === 1 ? '/admin' : '/');
    }

    public function logout(): never
    {
        unset($_SESSION['user_id'], $_SESSION['role_id'], $_SESSION['name']);
        session_regenerate_id(true);
        redirect('/');
    }

    public function showSignup(): string
    {
        return View::render('site/signup');
    }

    public function signup(): string
    {
        $input = [];
        foreach (self::FIELDS as $k => $_) {
            $input[$k] = $k === 'password' ? (string) ($_POST[$k] ?? '') : trim((string) ($_POST[$k] ?? ''));
        }

        $errors = [];
        foreach (self::FIELDS as $k => [$label, $max]) {
            if ($input[$k] === '') {
                $errors[] = $label . ' is required.';
            } elseif (mb_strlen($input[$k]) > $max) {
                $errors[] = $label . ' must be at most ' . $max . ' characters.';
            }
        }
        if ($input['email'] !== '' && filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email is not valid.';
        }
        $repo = new UserRepository(Database::connection());
        if ($errors === [] && $repo->nameExists($input['name'])) {
            $errors[] = 'That username is already taken.';
        }
        if ($errors !== []) {
            foreach ($errors as $msg) {
                flash('error', $msg);
            }
            unset($input['password']);
            $_SESSION['old'] = $input;
            try {
                return View::render('site/signup');
            } finally {
                unset($_SESSION['old']);
            }
        }

        $repo->create($input);
        flash('success', 'Account created. Please sign in.');
        redirect('/login');
    }
}
