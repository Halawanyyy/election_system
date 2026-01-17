<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\UserRole;
use Closure;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    public function handle(Request $request, Closure $next): Response
    {
        
    }
}
