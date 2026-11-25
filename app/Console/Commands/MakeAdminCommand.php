<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MakeAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin {--email= : Admin email} {--name= : Admin name} {--password= : Admin password} {--role=super_admin : Admin role (super_admin or editor)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Kobaligids administrator securely';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('--- Kobaligids Admin Creator ---');

        $name = $this->option('name') ?: $this->ask('Enter Administrator Name');
        $email = $this->option('email') ?: $this->ask('Enter Administrator Email');
        $role = $this->option('role') ?: $this->choice('Select Admin Role', ['super_admin', 'editor'], 0);
        $password = $this->option('password') ?: $this->secret('Enter Password (min 8 chars)');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'role' => 'required|in:super_admin,editor',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return 1;
        }

        $admin = Admin::create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $roleModel = Role::where('name', $role)->first();
        if ($roleModel) {
            $admin->roles()->sync([$roleModel->id]);
        }

        $this->info("Administrator {$admin->name} ({$admin->email}) created successfully as [{$admin->role}].");
        return 0;
    }
}
