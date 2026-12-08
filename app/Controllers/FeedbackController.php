<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\FeedbackRepository;
use App\Services\FormValidator;

final class FeedbackController
{
    private const FIELDS = [
        'firstname' => ['First name', 30],
        'lastname' => ['Last name', 30],
        'email' => ['Email', 250],
        'phone_number' => ['Phone', 20],
        'subject_name' => ['Subject', 350],
        'note' => ['Message', 1000],
    ];

    public function show(): string
    {
        return View::render('site/feedback', ['title' => 'Contact Us - CauVang Bakery']);
    }

    public function submit(): string
    {
        $input = [];
        foreach (self::FIELDS as $k => $_) {
            $input[$k] = trim(input($_POST, $k));
        }

        $errors = FormValidator::errors($input, self::FIELDS);
        if ($errors !== []) {
            foreach ($errors as $msg) {
                flash('error', $msg);
            }
            $_SESSION['old'] = $input;
            try {
                return View::render('site/feedback', ['title' => 'Contact Us - CauVang Bakery']);
            } finally {
                unset($_SESSION['old']);
            }
        }

        (new FeedbackRepository(Database::connection()))->create($input);
        flash('success', 'Thank you for your feedback!');
        redirect('/feedback');
    }
}
