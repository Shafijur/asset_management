<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class FooterIconCotroller extends Controller
{

    function index(){
    $banner_icons = DB::table("footer_icon")->get();

    foreach ($banner_icons as $asset) {

        if (!$asset->warenti) {
            $asset->auto_status = 'No Warranty';
            continue;
        }

        $today = Carbon::today();
        $warrantyDate = Carbon::parse($asset->warenti);

        if ($warrantyDate->isFuture()) {
            $asset->auto_status = 'Under Warranty';
        } elseif ($warrantyDate->isToday()) {
            $asset->auto_status = 'Expires Today';
        } else {
            $asset->auto_status = 'Expired';
        }
    }

    return view("back_end.footer_icon.index", compact("banner_icons"));
}


    function create(){
    $banner_icons = DB::table("footer_icon")->get();
    $categories = DB::table("about_skill")->get();
    $depart = DB::table("first_anim")->get();
    $locas = DB::table("about_icon")->get();
    $suplay = DB::table("supplier")->get();




    return view(
        "back_end.footer_icon.create",
        compact("banner_icons", "categories", "depart", "locas", "suplay")
    );
}


    // Store a newly created banner
    public function store(Request $request)
    {

        $request->validate([
    'a_id'       => 'required',
    'a_name'     => 'required',
    'a_catagori' => 'required',
    'locatio'    => 'required',
    'dep'        => 'required',
    'suplay'     => 'required',
    'warenti'    => 'required|date', // ✅ date validation
    'price'      => 'required|numeric',
]);


        DB::table('footer_icon')->insert([
            'a_id'        => $request->a_id,
            'a_name'      => $request->a_name,
            'a_catagori'  => $request->a_catagori,
            'locatio'     => $request->locatio,
            'dep'         => $request->dep,
            'suplay'      => $request->suplay,
            'warenti'     => $request->warenti,
            'price'       => $request->price,
        ]);
        return redirect()->route('footer_icon.index')->with('success','Assets created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('footer_icon')->where('id', $request->id)->delete();
        return redirect()->route('footer_icon.index')->with('success', 'Assets deleted successfully!');
    }



        public function edit(Request $request)
{
    $banner_icons = DB::table('footer_icon')->where('id', $request->id)->first();

    $categories = DB::table("about_skill")->get();
    $depart     = DB::table("first_anim")->get();
    $locas      = DB::table("about_icon")->get();
    $suplay     = DB::table("supplier")->get();

    return view('back_end.footer_icon.edit', compact('banner_icons', 'categories', 'depart', 'locas', 'suplay'));
}


               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'a_id' => 'required',
                'a_name' => 'required',
                'a_catagori' => 'required',
                'locatio' => 'required',
                'dep' => 'required',
                'suplay' => 'required',
                'warenti' => 'required',
                'price' => 'required',
            ]);

            DB::table('footer_icon')->where('id', $request->id)->update([
                'a_id'        => $request->a_id,
                'a_name'      => $request->a_name,
                'a_catagori'  => $request->a_catagori,
                'locatio'     => $request->locatio,
                'dep'         => $request->dep,
                'suplay'      => $request->suplay,
                'warenti'     => $request->warenti,
                'price'       => $request->price,
            ]);

            return redirect()->route('footer_icon.index')->with('success', 'Assets updated successfully!');
            }


public function history($id)
{
    $asset = DB::table('footer_icon')->where('id', $id)->first();

    $histories = DB::table('asset_service_logs')
        ->where('asset_id', $id)
        ->orderBy('service_date', 'DESC')
        ->get();

    return view('back_end.footer_icon.history', compact('asset', 'histories'));
}
public function historyStore(Request $request)
{
    $request->validate([
        'asset_id' => 'required|integer',
        'service_date' => 'required|date',
        'problem' => 'required',
        'action_taken' => 'required',
        'cost' => 'nullable|numeric',
    ]);

    DB::table('asset_service_logs')->insert([
        'asset_id' => $request->asset_id,
        'service_date' => $request->service_date,
        'problem' => $request->problem,
        'action_taken' => $request->action_taken,
        'service_by' => $request->service_by,
        'cost' => $request->cost ?? 0,
        'next_service_date' => $request->next_service_date,
        'notes' => $request->notes,
        'created_at' => now(),
    ]);

    return back()->with('success', 'Service history added successfully!');
}

public function historyDelete(Request $request)
{
    DB::table('asset_service_logs')->where('id', $request->id)->delete();
    return back()->with('success', 'Service history deleted!');
}


public function downloadPdf($id)
{
    $asset = DB::table('footer_icon')->where('id', $id)->first();
    $pdf = Pdf::loadView('back_end.footer_icon.asset_pdf', compact('asset'))
        ->setPaper([0, 0, 216, 144]); // 5x3 inch card

    return $pdf->download('asset-card-'.$asset->a_id.'.pdf');
}

}
