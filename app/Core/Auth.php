<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    /** True for an existing user row whose role is administrator (role_id 1). */
    public static function isAdmin(?array $user): bool
    {
        return $user !== null && (int) $user['role_id'] === 1;
    }

    /** Route middleware: guests are sent to /login, signed-in non-admins get 403. The role is read from the DB row. */
    public static function requireAdmin(): void
    {
        $user = session_user();
        if ($user === null) {
            flash('error', 'Please sign in as an administrator.');
            redirect('/login');
        }
        if (!self::isAdmin($user)) {
            throw new HttpException(403, 'Forbidden');
        }
    }
}
