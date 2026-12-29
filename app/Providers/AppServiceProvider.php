<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Category;
use App\Models\CustomerProfile;
use App\Models\MitraProfile;
use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use App\Services\FirestoreService;
use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use RuntimeException;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Factory::class, function (): Factory {
            $projectId = config('services.firebase.project_id');
            $credentials = config('services.firebase.credentials');
            $credentialsJson = env('FIREBASE_CREDENTIALS_JSON');

            if (!$projectId) {
                throw new RuntimeException('FIREBASE_PROJECT_ID belum dikonfigurasi.');
            }

            if ($credentialsJson) {
                $serviceAccount = json_decode($credentialsJson, true);
                if (!is_array($serviceAccount)) {
                    throw new RuntimeException('FIREBASE_CREDENTIALS_JSON harus berisi JSON Service Account yang valid.');
                }

                return (new Factory())
                    ->withProjectId($projectId)
                    ->withServiceAccount($serviceAccount);
            }

            if (!$credentials) {
                throw new RuntimeException('FIREBASE_CREDENTIALS atau FIREBASE_CREDENTIALS_JSON belum dikonfigurasi.');
            }

            $isAbsolutePath = str_starts_with($credentials, '/')
                || preg_match('/^[A-Za-z]:[\\\\\\/]/', $credentials) === 1;
            $credentialsPath = $isAbsolutePath
                ? $credentials
                : base_path($credentials);

            if (!is_file($credentialsPath)) {
                throw new RuntimeException("File Firebase credentials tidak ditemukan: {$credentials}");
            }

            return (new Factory())
                ->withProjectId($projectId)
                ->withServiceAccount($credentialsPath);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!filter_var(config('services.firebase.firestore_enabled', false), FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        $models = [
            Address::class,
            Category::class,
            CustomerProfile::class,
            MitraProfile::class,
            Order::class,
            Review::class,
            Service::class,
            User::class,
        ];

        foreach ($models as $model) {
            $model::saved(function ($instance): void {
                if (!isset($instance->id)) {
                    return;
                }

                try {
                    app(FirestoreService::class)->put(
                        $instance->getTable(),
                        (string) $instance->id,
                        $instance->getAttributes()
                    );
                } catch (Throwable $exception) {
                    report($exception);
                }
            });

            $model::deleted(function ($instance): void {
                if (!isset($instance->id)) {
                    return;
                }

                try {
                    app(FirestoreService::class)->delete(
                        $instance->getTable(),
                        (string) $instance->id
                    );
                } catch (Throwable $exception) {
                    report($exception);
                }
            });
        }
    }
}
