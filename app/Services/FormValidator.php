<?php
declare(strict_types=1);

namespace App\Services;

final class FormValidator
{
    /**
     * @param array<string,string> $input
     * @param array<string,array{0:string,1:int,2?:bool}> $fields key => [label, max length, required (default true)]
     * @return list<string>
     */
    public static function errors(array $input, array $fields): array
    {
        $errors = [];
        foreach ($fields as $key => $spec) {
            $label = $spec[0];
            $max = $spec[1];
            $required = $spec[2] ?? true;
            $value = $input[$key] ?? '';
            if ($value === '') {
                if ($required) {
                    $errors[] = $label . ' is required.';
                }
            } elseif (mb_strlen($value) > $max) {
                $errors[] = $label . ' must be at most ' . $max . ' characters.';
            }
        }
        if (isset($fields['email']) && ($input['email'] ?? '') !== '' && filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email is not valid.';
        }
        return $errors;
    }
}
