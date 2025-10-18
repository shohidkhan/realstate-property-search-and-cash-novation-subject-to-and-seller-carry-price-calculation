<?php

namespace App\Http\Controllers\Web\Backend\CMS\Home;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index() {
        $data  = CMS::where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_BANNER)->first();
        return view('backend.layouts.cms.home_banner.index',compact('data'));
    }
    public function update(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
    ]);

    // Try to find the record
    $data = CMS::where('page_name', PageEnum::HOME)
        ->where('section_name', SectionEnum::HOME_BANNER)
        ->first();

    $imageName = $data?->background_image; // use existing if exists

    // If a new file is uploaded
    if ($request->hasFile('background_image')) {
        // Delete old image if exists
        if ($data && $data->background_image) {
            $path = public_path($data->background_image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Upload new one
        $imageName = uploadImage($request->file('background_image'), 'banner');
    }

    // Create or update record
    CMS::updateOrCreate(
        [
            'page_name' => PageEnum::HOME,
            'section_name' => SectionEnum::HOME_BANNER,
        ],
        [
            'title' => $request->title,
            'description' => $request->description,
            'background_image' => $imageName,
        ]
    );

    return redirect()
        ->route('admin.cms.banner.index')
        ->with('t-success', 'Banner updated successfully');
}

}