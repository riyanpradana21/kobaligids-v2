<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create 
                            {--name= : Name of the administrator}
                            {--email= : Email address of the administrator}
                            {--password= : Password for the administrator}
                            {--role=super_admin : Role of the administrator (super_admin or editor)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new administrator account safely';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Enter administrator name');
        $email = $this->option('email') ?: $this->ask('Enter administrator email');
        $roleName = $this->option('role') ?: $this->choice('Select role', ['super_admin', 'editor'], 0);
        $password = $this->option('password') ?: $this->secret('Enter password (min 8 characters)');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'role' => $roleName,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'role' => 'required|in:super_admin,editor',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $admin = Admin::create([
            'name' => $name,
            'email' => $email,
            'role' => $roleName,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        // Attach role if exists
        $role = Role::where('name', $roleName)->first();
        if ($role) {
            $admin->roles()->syncWithoutDetaching([$role->id]);
        }

        $this->info("Administrator '{$admin->name}' ({$admin->email}) created successfully with role '{$admin->role}'.");
        return self::SUCCESS;
    }
}
