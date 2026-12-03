<?php

namespace App\Http\Middleware;

use Closure;
use App;

use Request;
use Cookie;
use App\Services\FirebaseService;
use Input;

use Stevebauman\Location\Facades\Location;

class FrontendCityBookMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public $cookies = [];


    public
    function handle($request, Closure $next, $plan = null)
    {
        $utilTracking = new App\Utils\TrackingUtil();
        $response = $next($request);
        $result = $utilTracking->managerAllowRoutes($request, $next,1);//CMS TRACKING
        $allowView = $result['success'];
        $actionUrlManagement = $result['data']['url'];
        if ($allowView) {
            $utilTracking->managerCounters([
                'type' => $actionUrlManagement,
                'data' => $result['data']
            ]);
        } else {
            $typeRender = $result['typeRender'];
            if ($typeRender == '404') {
                abort(404);
            } else if ($typeRender == '202') {
                return redirect()->route($result['data']['url'], $result['data']['params']);
            } else if ($typeRender == 'login') {
              //  $urlLogin=route('homePage',app()->getLocale())
                return response()->view('errors.401', [
                    'message' => 'Acceso no autorizado.!',
                    'type'    => 'managerProcess',
                    'reason'  => 'TOKEN_INVALID',
                    'urlLogin'  => 'TOKEN_INVALID',

                ], 401);
            } else if ($typeRender == '401') {

                return response()->view('errors.401', [
                    'message' => 'Acceso no autorizado.!',
                    'type'    => 'managerProcess',
                    'reason'  => 'TOKEN_INVALID',
                ], 401);
            } else if ($typeRender == '') {
                $utilTracking->managerCounters([
                    'type' => $actionUrlManagement,
                    'data' => $result['data']
                ]);
            }
        }


        if (!$request->secure() && env('APP_ENV') === 'production') {
            if (env('ssl_secure')) {
                return redirect()->secure($request->getRequestUri());

            }
        }
        return $response;

    }
}
