<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ATTOMService;
use App\Services\CashOfferPriceService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PropertySearchController extends Controller
{
    use ApiResponse;
    protected $attom;

    public function __construct(ATTOMService $attom)
    {
        $this->attom = $attom;
    }

    public function propertySearch(Request $request)
    {

        $fullAddress = $request->input('address');

        $parts = explode(',', $fullAddress);
        $address1 = trim($parts[0]);                 // Street
        $address2 = trim($parts[1] ?? '');           // City, State

        // return $address1;

        $property = $this->attom->getPropertyDetails($address1, $address2);

        return $property;

        // return $property;
        $bedrooms = $property['building']['rooms']['beds'] ?? null;
        $bathrooms = $property['building']['rooms']['bathstotal'] ?? null;
        $squareFootage = $property['building']['size']['livingsize'] ?? null;

        if($bedrooms == null || $bathrooms == null ||  $squareFootage == null){
            return $this->error([],'Property details not found.', 404);
        }


        $result = [
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'square_footage' => $squareFootage,
        ];

        $cashInvestorPrice = $this->attom->getCashInvestorPrice($property);
        $cashOfferPrice = $this->calculateCashOfferPrice($cashInvestorPrice);
        // return $cashOfferPrice;


        $propertyCurrentValues = $this->attom->getPropertyCurrentValues($address1, $address2);
        // return $propertyCurrentValues;
        $novationOfferRange = $this->calculateNovation($propertyCurrentValues);

        $comps = $this->attom->getComparableProperties($property);

        // return $comps;

        $data = [
            'property_details' => $result,
            'cashOfferRange' => $cashOfferPrice,
            'comparable_properties' => $comps,
            'novationOfferRange' => $novationOfferRange,
        ];

        return $this->success($data, 'Property search results retrieved successfully.',200);
    }


    protected function calculateCashOfferPrice($buyingPrice)
    {
        $firstDeduction = $buyingPrice - 35000;
        $secondDeduction = $buyingPrice - 10000;

        $offerRange  = "$"."{$firstDeduction}"." - "."$"."{$secondDeduction}";
        return $offerRange;
    }

    protected function calculateNovation($price){

        if($price == null){
            return "N/A";
        }
        $price  = $price * 0.9;
        $firstDeduction = round($price) - 35000;
        $secondDeduction = round($price) - 10000;
         $NovationOfferRange  = "$"."{$firstDeduction}"." - "."$"."{$secondDeduction}";
        return $NovationOfferRange;
    }
}
