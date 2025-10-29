<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ATTOMService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {

    }

    public function getPropertyDetails($address1, $address2)
    {

        // return [$address1, $address2];
        $baseUrl = config('services.atom.baseurl');
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
          ->get("$baseUrl/propertyapi/v1.0.0/sale/detail?address1=$address1&address2=$address2");

        //   return $response->json();

       return $response->json()['property'][0] ?? null;
    }

    public function getComparableProperties($latitude, $longitude)
    {
        $baseUrl = config('services.atom.baseurl');
        $response = Http::withHeaders([
             'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(60)
        ->get("{$baseUrl}/propertyapi/v1.0.0/sale/snapshot?latitude=$latitude&longitude=$longitude&radius=0.5");


         $salesData = $response->json()['property'];
        //  return $salesData;

         $results = [];

         if (!empty($salesData)) {
            foreach ($salesData as $item) {
                $amount = data_get($item, 'sale.amount.saleamt');
                $address = data_get($item, 'address.oneLine');

                if (!$amount) {
                    continue; // Skip items with no sale amount
                }

                $results[] = [
                    'attom_id' => $item['identifier']['attomId'] ,
                    'address' => $address,
                    'sale_amount' => $amount,
                ];
            }
        }

        // return $results;


        $mortgageFiltered = $this->mortgageFilter($results);

        return $mortgageFiltered;
    }

    public function getPropertyCurrentValues($address1, $address2)
    {
        $baseUrl = config('services.atom.baseurl');

        $headers = [
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key'),
        ];

        // 1️⃣ Try to get AVM (Automated Valuation Model)
        $response = Http::withHeaders($headers)
            ->timeout(60)
            ->get("$baseUrl/propertyapi/v1.0.0/attomavm/detail", [
                'address1' => $address1,
                'address2' => $address2,
            ]);

        $data = $response->json();

        // Safely check for nested keys
        $currentValue = $data['property'][0]['avm']['amount']['value'] ?? null;

        // 2️⃣ If not found, fallback to basicprofile
        if (!$currentValue) {
            $response = Http::withHeaders($headers)
                ->timeout(60)
                ->get("$baseUrl/propertyapi/v1.0.0/property/basicprofile", [
                    'address1' => $address1,
                    'address2' => $address2,
                ]);

            $data = $response->json();
            $currentValue = $data['property'][0]['assessment']['market']['mktTtlValue'] ?? null;
        }

        return $currentValue ?? null ;
    }

    public function getCashInvestorPrice($property)
    {
        if(!$property['sale']['amount']){
            return 0;
        }

        return $property['sale']['amount']['saleamt'] ?? 0;
    }


    public function getEstimatedMarketRentalValue($address1,$address2){
        $baseUrl = config(('services.atom.baseurl'));
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
          ->get("$baseUrl/propertyapi/v1.0.0/valuation/rentalavm?address1=$address1&address2=$address2");
          $dataJson = $response->json();

            $currentValue = $dataJson['property'][0]['rentalAvm']['estimatedRentalValue'] ?? 0;
            $attomId = $dataJson['status']['attomId'];
          return [
            'attom_id' => $attomId,
            'estimated_market_rental_value_per_month' => $currentValue,
          ];
    }

    public function getEstimatedMortgageBalance($attomId){
        $baseUrl = config(('services.atom.baseurl'));
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
          ->get("$baseUrl/propertyapi/v1.0.0/property/detailmortgage?attomid=$attomId");


          $dataResponse = $response->json();

          return $dataResponse['property'][0]['mortgage']['amount'] ?? null;
    }


    protected function mortgageFilter($properties) {

        // return $properties;
       $filtered = [];

        foreach($properties as $prop) {
            $attomId = $prop['attom_id'];

            $response = Http::withHeaders([
                'accept' => 'application/json',
                'apikey' => config('services.atom.api_key'),
            ])->get("https://api.gateway.attomdata.com/propertyapi/v1.0.0/property/detailmortgageowner?attomid={$attomId}");

            $data = $response->json()['property'][0] ?? null;

                // return $data;

            if(!$data) continue;

            $mortgage = $data['mortgage'] ?? null;

            $suffixes = ['LLC', 'Inc', 'Corp', 'LP', 'LLP', 'Holdings', 'Properties', 'Investments', 'Capital', 'Enterprises'];
            if(!isset($mortgage['amount'])  || $mortgage['amount'] == 0) {
                // No mortgage → keep
                $ownerName  = $data['owner']['owner1']['fullname'];

                $hasSuffix = Str::contains($ownerName, $suffixes);

                if($hasSuffix) {
                    $filtered[] = $prop ;
                }
            }
            elseif(isset($mortgage['term']) && $mortgage['term'] <= 18) {
                // Mortgage term < 18 → keep
                $ownerName  = $data['owner']['owner1']['fullname'];

                $hasSuffix = Str::contains($ownerName, $suffixes);
                if($hasSuffix) {
                    $filtered[] = $prop ;
                }
            }
        }

        return $filtered;

    }
}