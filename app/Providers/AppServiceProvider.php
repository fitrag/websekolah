<?php

namespace App\Providers;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Data lonceng notifikasi pesan masuk di header admin.
        View::composer('layout_adm.app', function ($view) {
            $user = Auth::user();
            $canViewMessages = $user ? $user->hasAccess('pesan') : false;
            $unreadCount = 0;
            $unreadMessages = collect();

            if ($canViewMessages) {
                $unreadCount = Comment::whereNull('read_at')->count();

                if ($unreadCount > 0) {
                    $unreadMessages = Comment::with('berita')
                        ->whereNull('read_at')
                        ->latest()
                        ->take(4)
                        ->get();
                }
            }

            $view->with([
                'headerCanViewMessages' => $canViewMessages,
                'headerUnreadCount' => $unreadCount,
                'headerUnreadMessages' => $unreadMessages,
            ]);
        });
    }
}
