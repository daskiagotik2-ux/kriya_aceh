<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => User::when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }
}
