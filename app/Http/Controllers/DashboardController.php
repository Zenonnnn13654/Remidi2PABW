<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Modules\Lowongan\Models\Lowongan;
use Modules\Lamaran\Models\Lamaran;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'totalLowongan' => Lowongan::count(),
                'totalLamaran' => Lamaran::count(),
                'totalUsers' => User::count(),
            ]);
        }

        return view('dashboard', [
            'totalLowongan' => Lowongan::count(),
            'totalLamaran' => Lamaran::where(
                'user_id',
                $user->id
            )->count(),
            'totalUsers' => null,
        ]);
    }
}
