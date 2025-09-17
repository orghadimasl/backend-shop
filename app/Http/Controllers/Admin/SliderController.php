<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class SliderController extends Controller
{
        public function index()
    {
        $sliders = Slider::latest()->paginate(5);

        confirmDelete('Delete Product', 'Apakah kamu yakin menghapus ini?');
        return view('admin.slider.index', compact('sliders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image'         => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'title'         => 'required',
            'description'   => 'nullable',
            'link'          => 'required'
        ]);

        $image = $request->file('image');
        $image->storeAs('sliders', $image->hashName(), 'public');

        $sliders = Slider::create([
            'image' => $image->hashName(),
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'slug' => Str::slug($request->name, '-')
        ]);

        if (!$sliders) {
            Alert::success('Created Failed', 'Slider Gagal Disimpan');
            return redirect()->route('admin.slider.index');
        }

        Alert::success('Created Successfully', 'Slider Berhasil Disimpan');
        return redirect()->route('admin.slider.index');
    }

        public function destroy(Slider $slider)
    {
        if (!$slider) {
            Alert::error('Delete Failed', 'Slider gagal dihapus');
            return redirect()->route('admin.slider.index');
        }
        Storage::disk('public')->delete('sliders/' . basename($slider->image));
        $slider->delete();

        Alert::success('Deleted Succesfully', 'Slider berhasil di hapus');
        return redirect()->route('admin.slider.index');
    }



}
