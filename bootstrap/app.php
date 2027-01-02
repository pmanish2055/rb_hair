<?php

// Vendor packages (sluggable, intervention/image) emit PHP 8.4
// implicit-nullable deprecation notices; they are harmless and
// not actionable in app code, so keep dev-server output clean.
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

// Legacy compatibility: old packages (e.g. consoletvs/charts 5.x) call removed Laravel helpers.
if (!function_exists('array_flatten')) {
    function array_flatten($array, $depth = INF)
    {
        return \Illuminate\Support\Arr::flatten($array, $depth);
    }
}
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needles)
    {
        return \Illuminate\Support\Str::contains($haystack, $needles);
    }
}
if (!function_exists('ends_with')) {
    function ends_with($haystack, $needles)
    {
        return \Illuminate\Support\Str::endsWith($haystack, $needles);
    }
}
if (!function_exists('starts_with')) {
    function starts_with($haystack, $needles)
    {
        return \Illuminate\Support\Str::startsWith($haystack, $needles);
    }
}

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

return $app;
