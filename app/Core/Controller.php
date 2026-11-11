<?php

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], ?string $layout = 'app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    protected function redirect(string $url): void
    {
        Response::redirect($url);
    }

    protected function back(): void
    {
        Response::back();
    }

    protected function flash(string $key, mixed $value = null): mixed
    {
        return Session::flash($key, $value);
    }

    protected function validateCsrf(Request $request): void
    {
        $token = $request->input('_csrf_token');
        if (!Session::validateCsrf($token)) {
            $this->flash('error', 'Token keamanan (CSRF) tidak valid atau sesi telah kedaluwarsa.');
            $this->back();
        }
    }
}
