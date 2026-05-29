<?php

namespace App\Providers;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        // https://habr.com/ru/articles/794348/

        Model::shouldBeStrict();

        // But in production, log the violation instead of throwing an exception.
        if ($this->app->isProduction()) {
            Model::handleLazyLoadingViolationUsing(static function ($model, $relation) {
                $class = get_class($model);

                info(sprintf('Attempted to lazy load [%s] on model [%s].', $relation, $class));
            });
        }

        Relation::enforceMorphMap([
        ]);

        DB::listen(static function ($query) {
            if ($query->time > 1000) {
                Log::warning('An individual database query exceeded 1 second.', [
                    'sql' => $query->sql
                ]);
            }
        });


        if ($this->app->runningInConsole()) {
            $this->app[ConsoleKernel::class]->whenCommandLifecycleIsLongerThan(
                5000,
                function ($startedAt, $input, $status) {
                    $commandName = $input->getFirstArgument() ?? 'Unknown command';

                    Log::warning('A command took longer than 5 seconds.', [
                        'command' => $commandName,
                        'full_command' => $input->__toString(),
                        'execution_time_ms' => now()->diffInMilliseconds($startedAt),
                        'exit_status' => $status,
                        'script' => basename($_SERVER['SCRIPT_NAME'] ?? 'artisan'),
                        'php_version' => PHP_VERSION,
                    ]);
                }
            );
        } else {
            $this->app[HttpKernel::class]->whenRequestLifecycleIsLongerThan(
                5000,
                function ($startedAt, $request, $response) {
                    Log::warning('A request took longer than 5 seconds.', [
                        'method' => $request->method(),
                        'url' => $request->fullUrl(),
                        'path' => $request->path(),
                        'query_params' => $request->query->all(),
                        'ip' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'route_action' => $request->route()?->getActionName() ?? 'Unknown',
                        'response_status' => $response->getStatusCode(),
                        'execution_time_ms' => now()->diffInMilliseconds($startedAt),
                        'memory_usage_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
                        'script' => basename($request->server('SCRIPT_FILENAME')),
                    ]);
                }
            );
        }
    }
}
