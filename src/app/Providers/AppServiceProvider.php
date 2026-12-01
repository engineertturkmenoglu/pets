<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\Pet;
use App\Models\Reminder;
use Illuminate\Support\Facades\Route;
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
        Route::bind('pet', function (string $value) {
            $pet = Pet::query()->whereKey($value)->first();
            abort_if(! $pet || (auth()->check() && (int) $pet->user_id !== (int) auth()->id()), 404);

            return $pet;
        });

        Route::bind('conversation', function (string $value) {
            $c = Conversation::query()->whereKey($value)->first();
            abort_if(! $c || (auth()->check() && (int) $c->user_id !== (int) auth()->id()), 404);

            return $c;
        });

        Route::bind('reminder', function (string $value) {
            $r = Reminder::query()->whereKey($value)->first();
            abort_if(! $r || (auth()->check() && (int) $r->user_id !== (int) auth()->id()), 404);

            return $r;
        });
    }
}
