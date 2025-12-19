<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

// Only Admin can access
Route::get('/admin/dashboard', [AdminController::class, 'index'])->middleware('role:Admin');

// Only Manager can access
Route::get('/manager/dashboard', [ManagerController::class, 'index'])->middleware('role:Manager');

// Only User can access
Route::get('/profile', [UserController::class, 'profile'])->middleware('role:User');

// **Assign role to Alis (for testing)**
Route::get('/assign-role/{role}', function ($role) {
    $user = User::where('name', 'Alis')->first();

    if (!$user) {
        return 'User not found';
    }

    $user->role = $role; // 'Admin', 'Manager', or 'User'
    $user->save();

    return "Role '{$role}' assigned to {$user->name}";
});

