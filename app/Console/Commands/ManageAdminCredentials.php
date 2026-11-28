<?php

namespace App\Console\Commands;

use App\Http\Controllers\AdminAuthController;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class ManageAdminCredentials extends Command
{
    protected $signature = 'admin:credentials
                            {--username= : Custom admin username (cannot be "admin")}
                            {--password= : Strong password (min 8 chars with letters and numbers/symbols)}
                            {--email= : Allowed Google administrator email(s), comma-separated}
                            {--sync-db : Also update/create active super_admin in the users table}
                            {--clear-lockout : Clear localhost login rate-limiter locks}';

    protected $description = 'Create or update secure hashed admin portal credentials without hardcoded defaults';

    public function handle(): int
    {
        if ($this->option('clear-lockout')) {
            RateLimiter::clear('admin-login:127.0.0.1');
            RateLimiter::clear('admin-login:unknown');
            $this->info('Cleared localhost login rate-limiter locks.');
        }

        $username = (string) ($this->option('username') ?: $this->ask('Enter custom admin username (not "admin")'));
        if ($userErr = AdminAuthController::validateAdminUsername($username)) {
            $this->error($userErr);
            return self::FAILURE;
        }

        $password = (string) ($this->option('password') ?: $this->secret('Enter strong admin password (min 8 chars, letters + numbers/symbols)'));
        if (!$this->option('password')) {
            $confirm = (string) $this->secret('Confirm admin password');
            if (!hash_equals($password, $confirm)) {
                $this->error('Passwords do not match.');
                return self::FAILURE;
            }
        }

        if ($pwErr = AdminAuthController::validateStrongPassword($password, $username)) {
            $this->error($pwErr);
            return self::FAILURE;
        }

        $emailOption = $this->option('email');
        $hash = AdminAuthController::saveAdminCredentials($username, $password, $emailOption !== null ? (string) $emailOption : null);

        if ($this->option('sync-db') && Schema::hasTable('users')) {
            $targetEmail = null;
            if ($emailOption) {
                $list = explode(',', AdminAuthController::normalizeEmailList((string) $emailOption));
                $targetEmail = $list[0] ?? null;
            }

            $adminUser = User::whereIn('role', ['super_admin', 'super-admin', 'admin'])->first();
            if ($adminUser) {
                $adminUser->name = trim($username);
                if ($targetEmail) {
                    $adminUser->email = $targetEmail;
                }
                $adminUser->password = $hash;
                $adminUser->status = 'active';
                $adminUser->save();
            }
        }

        $this->info('Admin credentials updated securely in storage/app/admin_settings.json.');
        return self::SUCCESS;
    }
}
