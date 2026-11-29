<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Message to show the user when something unexpected fails.
     *
     * Exception messages can contain SQL, table names and file paths, so they are only added
     * when APP_DEBUG is on (local development). The full exception should still be logged.
     */
    protected function errorMessage(\Throwable $e, string $message = 'Something went wrong. Please try again.'): string
    {
        return config('app.debug') ? $message . ' (' . $e->getMessage() . ')' : $message;
    }
}
