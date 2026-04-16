<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;

class BannerIconController extends Controller
{
    function index(){
        $banner_icons = DB::table("banner_icon")->get();
        return view("back_end.banner_icon.index",compact("banner_icons"));
    }
    function create(){
        $banner_icons = DB::table("banner_icon")->get();
        return view("back_end.banner_icon.create",compact("banner_icons"));
    }

    // Store a newly created banner
    public function store(Request $request)
    {
        $request->validate([
            'link' => 'required',
        ]);

        DB::table('banner_icon')->insert([
            'link' => $request->link,
        ]);
        return redirect()->route('banner_icon.index')->with('success','Report created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('banner_icon')->where('id', $request->id)->delete();
        return redirect()->route('banner_icon.index')->with('success', 'Report deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $banner_icons = DB::table('banner_icon')->where('id', $request->id)->first();
            return view('back_end.banner_icon.edit', compact('banner_icons'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'link' => 'required',
            ]);

            DB::table('banner_icon')->where('id', $request->id)->update([
                'link' => $request->link,
            ]);

            return redirect()->route('banner_icon.index')->with('success', 'Report updated successfully!');
            }




            public function downloadPdf($id)
{
    $banner = DB::table('banner_icon')->where('id', $id)->first();

    if (!$banner) {
        abort(404);
    }

    $pdf = Pdf::loadView('back_end.banner_icon.pdf', [
        'banner' => $banner
    ]);

    return $pdf->download('report_'.$banner->id.'.pdf');
}


}
