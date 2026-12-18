<?php

namespace App\Http\Controllers;

use App\Mock\DashboardOrmawa;

class DashboardController extends Controller
{
    public function index(string $role)
    {
        $view = $role.'.dashboard';

        if (! view()->exists($view)) {
            return view('placeholder', ['judul' => 'Dashboard '.strtoupper($role)]);
        }

        return view($view, $role === 'ormawa' ? DashboardOrmawa::data() : []);
    }
}
