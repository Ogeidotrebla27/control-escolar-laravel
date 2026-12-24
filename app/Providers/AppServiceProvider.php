<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Models\Grade;
use App\Models\Personal;
use App\Models\Tutor;
use App\Observers\AlumnoObserver;
use App\Observers\GradeObserver;
use App\Observers\PersonalObserver;
use App\Observers\TutorObserver;
use Illuminate\Support\Facades\Gate;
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
        Alumno::observe(AlumnoObserver::class);
        Tutor::observe(TutorObserver::class);
        Personal::observe(PersonalObserver::class);
        Grade::observe(GradeObserver::class);

        Gate::define('ver escaneo', function ($user) {
            return $user->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']);
        });
    }
}
