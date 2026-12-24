<?php

namespace App\Http\Controllers\Api;

use App\Models\BusinessByRoutesMap;
use App\Models\Events\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Services\BusinessAppService;
use App\Http\Controllers\Controller;
use InvalidArgumentException;


class BusinessAppController extends Controller
{
    protected $serviceBusiness;

    public function __construct(BusinessAppService $service)
    {
        $this->serviceUser = $service;
    }


    public function getCategoriesBusiness(Request $request)
    {
        try {

            $params = [
                'filters' => [
                    'search_value' => [
                        'term' => $request->input('search', '')
                    ],
                    'category_id' => $request->input('category_id', 'all')
                ]
            ];

            $data = $this->serviceUser->getCategoriesBusiness($params);

            return response()->json($data);

        } catch (\Throwable $e) {


            return response()->json([]);
        }
    }

    public function searchNearbyBusinesses(Request $request)
    {
        try {
            $type = -1;
            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $radiusKm = $request->input('radius_km', 200); // Por defecto 10 km
            $subcategoryIds = $request->input('subcategoryIds'); // Array o vacío
            $type = $request->input('type'); // Array o vacío

            $onlyWithRedeemableRewards = $request->input('onlyWithRedeemableRewards', null);
            $onlyWithGamesActive = $request->input('onlyWithGamesActive', null);
            $onlyAlliedCompanies = $request->input('onlyAlliedCompanies', null);

            $searchQuery = $request->input('searchQuery', '');

            $data = $this->serviceUser->searchNearbyBusinesses($latitude, $longitude, $radiusKm, $subcategoryIds, $onlyWithRedeemableRewards, $onlyWithGamesActive, $onlyAlliedCompanies, $searchQuery, $type);
            return Response::json([
                "type" => $type,
                'success' => true,
                'message' => 'Inicio de sesión correcto.',
                'data' => $data,
            ]);


        } catch (\Throwable $e) {
            return Response::json([
                "type" => $type,
                'success' => false,
                "data" => [
                    "errors" => $e->getMessage()
                ],
                'message' => 'Error interno del servidor.',
            ], 500);
        }
    }

    public function searchNearbyRoutesManager(Request $request)
    {
        $model = new BusinessByRoutesMap();

        $params = $request->all();

        $data = $model->getDataRoutesManagerYapitas($params);

        return response()->json($data);
    }
    public function searchNearbyEventsManager(Request $request)
    {
        try {

            $model = new Event();

            $result = $model->getDataEventsYapitas(
                $request->all()
            );

            return response()->json($result);

        } catch (InvalidArgumentException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function getRouteManagerById(Request $request)
    {
        $validated = $request->validate([
            'routes_map_id' => [
                'required',
                'integer',
                'min:1'
            ]
        ]);
        $model = new BusinessByRoutesMap();

        $params = $request->all();

        $result = $model->getRouteManagerById($params);

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Ruta no encontrada.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function searchNearbyBusinessesShopManager(Request $request)
    {
        try {
            $type = $request->input('businessType', null);

            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $radiusKm = $request->input('radiusKm', 6); // Por defecto 10 km
            $subcategoryIds = $request->input('subcategoryIds'); // Array o vacío

            $onlyWithRedeemableRewards = $request->input('onlyWithRedeemableRewards', null);
            $onlyWithGamesActive = $request->input('onlyWithGamesActive', null);
            $onlyAlliedCompanies = $request->input('onlyAlliedCompanies', null);
            $onlyPromotions = $request->input('onlyPromotions', false);

            $searchQuery = $request->input('searchQuery', '');
            $allowLocation = $request->input('allowLocation', false);

            $paramsSend = [
                "latitude" => $latitude,
                "longitude" => $longitude,
                "radiusKm" => $radiusKm,
                "subcategoryIds" => $subcategoryIds,
                "onlyWithRedeemableRewards" => $onlyWithRedeemableRewards,
                "onlyWithGamesActive" => $onlyWithGamesActive,
                "onlyAlliedCompanies" => $onlyAlliedCompanies,
                "searchQuery" => $searchQuery,
                "type" => $type,
                "onlyPromotions" => $onlyPromotions
            ];
            $data = $this->serviceUser->searchNearbyBusinessesShopManager(
                $paramsSend);
            return Response::json([
                "type" => $type,
                'success' => true,
                'message' => 'Inicio de sesión correcto.',
                'data' => $data,
            ]);


        } catch (\Throwable $e) {
            return Response::json([
                "type" => $type,
                'success' => false,
                "data" => [
                    "errors" => $e->getMessage()
                ],
                'message' => 'Error interno del servidor.',
            ], 500);
        }
    }

    public function businessDetails(Request $request)
    {
        try {
            $type = -1;
            $businessId = $request->input('businessId');
            $data = $this->serviceUser->businessDetails($businessId);
            return Response::json([
                "type" => $type,
                'success' => true,
                'message' => 'Inicio de sesión correcto.',
                'data' => $data,
            ]);


        } catch (\Throwable $e) {
            return Response::json([
                "type" => $type,
                'success' => false,
                "data" => [
                    "errors" => $e->getMessage()
                ],
                'message' => 'Error interno del servidor.',
            ], 500);
        }
    }

    public function getDeparturesWithCustomers(Request $request)
    {
        try {
            $type = -1;
            $businessId = $request->input('businessId');
            $from = $request->input('from');
            $to = $request->input('to');

            $data = $this->serviceUser->getDeparturesWithCustomers($businessId, $from, $to);
            return Response::json([
                "type" => $type,
                'success' => true,
                'message' => 'Inicio de sesión correcto.',
                'data' => $data,
            ]);


        } catch (\Throwable $e) {
            return Response::json([
                "type" => $type,
                'success' => false,
                "data" => [
                    "errors" => $e->getMessage()
                ],
                'message' => 'Error interno del servidor.',
            ], 500);
        }
    }
}
