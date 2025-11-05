<?php

namespace Chayan\Recipe\Providers;

use Illuminate\Support\ServiceProvider;

class RecipeServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
		// You can bind things here if needed
	}

	/**
	 * Bootstrap services.
	 */
	public function boot(): void
	{
		// Load routes
		$this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');

		// Load views
		$this->loadViewsFrom(__DIR__ . '/../../resources/views', 'recipe');

		// Load migrations
		$this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

		// Publish views (optional)
		$this->publishes([
			__DIR__ . '/../../resources/views' => resource_path('views/vendor/recipe')
		], 'recipe-views');
	}
}
