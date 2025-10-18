<?php

namespace App\Http\Controllers\Api\CMS;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeCMSController extends Controller
{
    use ApiResponse;
    public function index(){
        $banner = CMS::select('title','description','background_image')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_BANNER)->first();

        $data = [
            'banner' => $banner,
        ];

        return $this->success($data, 'Data retrieved successfully',200);

    }
}