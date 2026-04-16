<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CvController extends Controller
{
    public function index()
    {
        $cvs = DB::table('cv')->get();
        return view('back_end.cv.index', compact('cvs'));
    }

    public function create()
    {
        return view('back_end.cv.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cvt' => 'required|mimes:pdf|max:2048'
        ]);

        $file = $request->file('cvt');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('.img/cv/'), $fileName);

        DB::table('cv')->insert([
            'name' => $request->name,
            'cvt' => $fileName,
        ]);

        return redirect()->route('cv.index')->with('success', 'CV Uploaded Successfully!');
    }

    public function edit($id)
    {
        $cv = DB::table('cv')->where('id', $id)->first();
        return view('back_end.cv.edit', compact('cv'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cvt' => 'nullable|mimes:pdf|max:2048'
        ]);

        $cv = DB::table('cv')->where('id', $id)->first();

        if (!$cv) {
            return redirect()->route('cv.index')->with('error', 'CV not found!');
        }

        $fileName = $cv->cvt;

        if ($request->hasFile('cvt')) {
            if ($cv->cvt && File::exists(public_path('.img/cv/' . $cv->cvt))) {
                File::delete(public_path('.img/cv/' . $cv->cvt));
            }

            $file = $request->file('cvt');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('.img/cv/'), $fileName);
        }

        DB::table('cv')->where('id', $id)->update([
            'name' => $request->name,
            'cvt' => $fileName,
        ]);

        return redirect()->route('cv.index')->with('success', 'CV Updated Successfully!');
    }

    public function destroy($id)
    {
        $cv = DB::table('cv')->where('id', $id)->first();
        if ($cv && File::exists(public_path('.img/cv/' . $cv->cvt))) {
            File::delete(public_path('.img/cv/' . $cv->cvt));
        }

        DB::table('cv')->where('id', $id)->delete();

        return redirect()->route('cv.index')->with('success', 'CV Deleted Successfully!');
    }
}