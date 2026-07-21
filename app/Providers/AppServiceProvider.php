<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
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
        $whereLike = function ($column, $value) {
            $driver = DB::getDriverName();
            $operator = $driver === 'pgsql' ? 'ilike' : 'like';

            return $this->where($column, $operator, $value);
        };

        $orWhereLike = function ($column, $value) {
            $driver = DB::getDriverName();
            $operator = $driver === 'pgsql' ? 'ilike' : 'like';

            return $this->orWhere($column, $operator, $value);
        };

        EloquentBuilder::macro('whereLike', $whereLike);
        QueryBuilder::macro('whereLike', $whereLike);
        EloquentBuilder::macro('orWhereLike', $orWhereLike);
        QueryBuilder::macro('orWhereLike', $orWhereLike);
    }
}
