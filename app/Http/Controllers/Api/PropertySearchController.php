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
        // return $parts;
        $address1 = trim($parts[0]);                 // Street
        $address2 = trim($parts[1] ?? '');           // City, State
        $address3 = trim($parts[2] ?? '');           // City, State

        // // return $address1;
        // return [
        //     'address1' => $address1,
        //     'address2' => $address2 . ' ' . $address3,
        // ];
        $address2 = $address2 . ' ' . $address3;


        $city = $address2;
        $state = $address3;

        $property = $this->attom->getPropertyDetails($fullAddress, $address2);

        // return $property;

        $cityGeoCode = $property['location']['geoIdV4']['CS'] ?? null;
        $latitude= $property['location']['latitude'] ?? null;
        $longitude= $property['location']['longitude'] ?? null;
        // return [
        //     'latitude' => $latitude,
        //     'longitude' => $longitude,
        // ];
        // return $cityGeoCode;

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
        // return $cashInvestorPrice;
        $cashOfferPrice = $this->calculateCashOfferPrice($cashInvestorPrice);
        // return $cashOfferPrice;


        // return [
        //     'address1' => $address1,
        //     'address2' => $address2,
        // ];


        $propertyCurrentValues = $this->attom->getPropertyCurrentValues($address1, $address2);
        // return $propertyCurrentValues;
        $novationOfferRange = $this->calculateNovation($propertyCurrentValues);

        $comps = $this->attom->getComparableProperties($latitude,$longitude);
        // $comps = $this->attom->getComparableProperties($cityGeoCode);
        return $comps;

        // estimatedMarketRental value per month

        $estimatedMarketRental  = $this->attom->getEstimatedMarketRentalValue($address1, $address2);

         $estimatedMarketRentalValue = $estimatedMarketRental['estimated_market_rental_value_per_month'];
         $attomId = $estimatedMarketRental['attom_id'];


         $estimatedMortgageBalance = $this->attom->getEstimatedMortgageBalance($attomId);

        //  return $estimatedMortgageBalance;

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

        if($buyingPrice == 0){
            return "N/A";
        }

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
