<?php

namespace App\Http;

use App\CsrfTokenManager;
use App\Request;

final class CsrfMiddleware
{
    public static function handle(): void
    {
        if (Request::method() !== 'POST') {
            return;
        }

        $referer = Request::referer();
        if (!$referer || parse_url($referer, PHP_URL_HOST) !== $_SERVER['HTTP_HOST']) {
            http_response_code(403);
            exit('Invalid referer');
        }

        $formToken   = Request::post('_csrf');
        $cookieToken = Request::cookie('csrf_token');

        if (!$formToken || !CsrfTokenManager::validate($formToken, $cookieToken)) {
            http_response_code(403);
            exit('CSRF validation failed');
        }

        CsrfTokenManager::clear();
    }
}