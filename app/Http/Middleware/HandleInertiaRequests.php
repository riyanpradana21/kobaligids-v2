<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'admin';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $admin = $request->user('admin');
        $locale = App::getLocale();
        $langFile = lang_path("{$locale}.json");
        $fallbackFile = lang_path('en.json');

        $translations = File::exists($langFile)
            ? json_decode(File::get($langFile), true) ?? []
            : (File::exists($fallbackFile) ? json_decode(File::get($fallbackFile), true) ?? [] : []);

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $admin ? [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'role' => $admin->role,
                    'avatar' => $admin->avatar,
                    'is_super_admin' => $admin->isSuperAdmin(),
                    'permissions' => $admin->getPermissionNames(),
                ] : null,
            ],
            'locale' => $locale,
            'supported_locales' => [
                ['code' => 'en', 'label' => 'English', 'short' => 'EN'],
                ['code' => 'nl', 'label' => 'Nederlands', 'short' => 'NL'],
                ['code' => 'id', 'label' => 'Indonesia', 'short' => 'ID'],
                ['code' => 'fr', 'label' => 'Français', 'short' => 'FR'],
            ],
            'translations' => $translations,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
            ],
            'app_url' => config('app.url'),
            'csrf_token' => csrf_token(),
        ];
    }
}
