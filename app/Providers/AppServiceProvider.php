<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::share('people', [
            [
               'name'  => 'Student 1',
                'code'  => '25GMCA59',
                'file'  => 'student1.jpg',
                'email' => 'nisha@gmail.com',
            ],
            [
                
                'name'  => 'Student 2',
                'code'  => '25GMCA24',
                'file'  => 'student2.jpg',
                'email' => 'hetvi@gmail.com',
            ],
            [
                 'name'  => 'Student 3',
                'code'  => '25GMCA66',
                'file'  => 'student3.jpg',
                'email' => 'mariddhi672@gmail.com',
            ],
        ]);
    }
}
