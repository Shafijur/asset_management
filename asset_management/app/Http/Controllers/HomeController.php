<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $u_id = Auth::id();
        $role = (int) DB::table('users')->where('id', $u_id)->value('role');

        // ---------- ADMIN DASHBOARD ----------
        if ($role === 1) {
            return $this->dashboard(); // Dashboard function call
        }
        if ($role === 2) {
            return $this->dashboard(); // Dashboard function call
        }

        // ---------- NORMAL USER PAGE ----------
        $logo = DB::table("logo")->first();

        return view('index', [
            'logo'  => $logo,
        ]);
    }

    // ============================
    //      ADMIN DASHBOARD
    // ============================
   public function dashboard()
{
    // Total counts
    $totalAssets      = DB::table('footer_icon')->count();
    $totalUsers       = DB::table('users')->count();
    $totalSkills      = DB::table('about_skill')->count();
    $totalFirstAnim   = DB::table('first_anim')->count();
    $totalAbouticon   = DB::table('about_icon')->count();
    $totalBannericon  = DB::table('banner_icon')->count();
    $totalCv          = DB::table('cv')->count();
    $totalSupplier    = DB::table('supplier')->count();

    $logo = DB::table('logo')->first();

    // Warranty Status Counts
    $allAssets = DB::table('footer_icon')->get();

    $underWarranty = 0;
    $expiresToday  = 0;
    $expired       = 0;
    $noWarranty    = 0;

    $today = \Carbon\Carbon::today();

    foreach ($allAssets as $asset) {
        if (!$asset->warenti) {
            $noWarranty++;
            continue;
        }

        $warrantyDate = \Carbon\Carbon::parse($asset->warenti);

        if ($warrantyDate->isFuture()) {
            $underWarranty++;
        } elseif ($warrantyDate->isToday()) {
            $expiresToday++;
        } else {
            $expired++;
        }
    }

    return view('dashboard', compact(
        'totalAssets', 'totalUsers', 'totalSkills', 'totalFirstAnim',
        'totalAbouticon', 'totalBannericon', 'totalCv','totalSupplier',
        'underWarranty', 'expiresToday', 'expired', 'noWarranty','logo'
    ));
}




}
