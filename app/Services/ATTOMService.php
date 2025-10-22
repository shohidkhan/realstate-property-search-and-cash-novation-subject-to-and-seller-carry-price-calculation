<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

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
        $baseUrl = config('services.resend.baseurl');
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
          ->get("$baseUrl/propertyapi/v1.0.0/sale/detail?address1=$address1&address2=$address2");

        //   return $response->json();

       return $response->json()['property'][0] ?? null;
    }

    public function getComparableProperties($property)
    {
        $baseUrl = config('services.resend.baseurl');
        $street = $property['address']['line1'];
        $city = $property['address']['locality'];
        $state = $property['address']['countrySubd'];
        $zip = $property['address']['postal1'];
        $county = $property['area']['countrysecsubd'];
        $response = Http::withHeaders([
             'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
        ->get("{$baseUrl}/property/v2/salescomparables/address/{$street}/{$city}/{$county}/{$state}/{$zip}");
        //   ->get("$this->baseUrl/propertyapi/v1.0.0/property/comparable/sales", [
        //       'address1' => $address1,
        //       'address2' => $address2,
        //       'radius' => $radius,
        //       'days' => $days,
        //   ]);

        // return $response->json();

         $salesData = $response->json()['RESPONSE_GROUP']['RESPONSE']['RESPONSE_DATA']['PROPERTY_INFORMATION_RESPONSE_ext']['SUBJECT_PROPERTY_ext']['PROPERTY'];

        //  return $salesData;

         $results = [];

         if (!empty($salesData)) {
            foreach ($salesData as $index => $item) {
                // Skip the first one (index 0)
                if ($index === 0) continue;
                $property = $item['COMPARABLE_PROPERTY_ext'] ?? null;
                if ($property && isset($property['SALES_HISTORY']['@PropertySalesAmount'], $property['@_StreetAddress'])) {
                    $results[] = [
                        'street_address' => $property['@_StreetAddress'],
                        'sales_amount' => $property['SALES_HISTORY']['@PropertySalesAmount'],
                    ];
                }
            }
        }

        return $results;
    }

    public function getPropertyCurrentValues($address1, $address2)
    {
         $baseUrl = config('services.resend.baseurl');
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'apikey' => config('services.atom.api_key' ),
        ])->timeout(30)
          ->get("$baseUrl/propertyapi/v1.0.0/attomavm/detail?address1=$address1&address2=$address2");


        return $response->json()['property'][0]['avm']['amount']['value'] ?? null;
    }

    public function getCashInvestorPrice($property)
    {

        $saleAmount = $property['sale']['saleAmountData']['saleAmt'] ?? null;

        return $property['sale']['amount']['saleamt'];

        // return $property;
    }
}
