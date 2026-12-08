<?php
declare(strict_types=1);

use App\Services\FormValidator;

const FV_FIELDS = [
    'name' => ['Name', 5],
    'email' => ['Email', 30],
    'note' => ['Note', 10, false],
];

test('FormValidator: required fields are reported together', function () {
    $errors = FormValidator::errors([], FV_FIELDS);
    assert_same(['Name is required.', 'Email is required.'], $errors);
});

test('FormValidator: max length counts characters, not bytes', function () {
    $five = 'Đặng ';
    assert_same(5, mb_strlen($five));
    assert_true(strlen($five) > 5);
    assert_same([], FormValidator::errors(['name' => $five, 'email' => 'a@b.co'], FV_FIELDS));
    assert_same(['Name must be at most 5 characters.'], FormValidator::errors(['name' => 'Đặng Ơ', 'email' => 'a@b.co'], FV_FIELDS));
});

test('FormValidator: empty optional field is skipped', function () {
    assert_same([], FormValidator::errors(['name' => 'An', 'email' => 'a@b.co', 'note' => ''], FV_FIELDS));
    assert_same(['Note must be at most 10 characters.'], FormValidator::errors(['name' => 'An', 'email' => 'a@b.co', 'note' => str_repeat('x', 11)], FV_FIELDS));
});

test('FormValidator: email format is checked only when present', function () {
    assert_same(['Email is not valid.'], FormValidator::errors(['name' => 'An', 'email' => 'nope'], FV_FIELDS));
    assert_same(['Email is required.'], FormValidator::errors(['name' => 'An', 'email' => ''], FV_FIELDS));
});
