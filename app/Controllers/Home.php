<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing_page');
    }

    public function login(): string
    {
        return view('login');
    }

    public function register(): string
    {
        return view('register');
    }

    public function dashboard(): string
    {
        return view('templates/dashboard');
    }

    public function tryoutUtbk(): string
    {
        return view('templates/dashboard');
    }

    public function utbk2025(): string
    {
        return view('templates/dashboard');
    }

    public function skd2025(): string
    {
        return view('templates/dashboard');
    }

    public function simakUi2025(): string
    {
        return view('templates/dashboard');
    }

    public function stan2025(): string
    {
        return view('templates/dashboard');
    }

    public function uka2Dtps(): string
    {
        return view('templates/dashboard');
    }

    public function pembahasanUsm(): string
    {
        return view('templates/dashboard');
    }

    public function lha2023(): string
    {
        return view('templates/dashboard');
    }

    public function challenge(): string
    {
        return view('templates/dashboard');
    }
}
