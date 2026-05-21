<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // $this->app->bind(LoginResponse::class, function () {

        //     return new class implements LoginResponse {

        //         public function toResponse($request)
        //         {
        //             $user = auth()->user();

        //             if ($user->role === 'cashier') {
        //                 return redirect('/cashier');
        //             }

        //             return redirect('/admin');
        //         }
        //     };
        // });
    }
}