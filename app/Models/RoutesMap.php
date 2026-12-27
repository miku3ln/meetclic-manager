<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RoutesMap extends Model
{
    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_INACTIVE = 'INACTIVE';
    /**
     * The database table used by the model.
     *
     * @var string
     */

    protected $table = 'routes_map';

    protected $fillable = array('type', 'name', 'description','status','options_map',"src","latitude","longitude");

    public $timestamps = true;


    public function getTouristGuidesByRoute($params)
    {
        $routesMapId = filter_var(
            $params['routes_map_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($routesMapId === false) {
            return [];
        }

        // ==========================================
        // GUIAS ASIGNADOS A LA RUTA
        // ==========================================

        $rows = DB::table('routes_map_by_tourist_guide as rmg')

            ->join(
                'tourist_guide as tg',
                'tg.id',
                '=',
                'rmg.tourist_guide_id'
            )

            ->join(
                'customer_by_profile as cbp',
                'cbp.id',
                '=',
                'tg.customer_by_profile_id'
            )

            ->join('users as u', 'u.id', '=', 'cbp.user_id')

            ->join('customer as c', 'c.id', '=', 'cbp.customer_id')

            ->join('people as p', 'p.id', '=', 'c.people_id')

            ->where('rmg.routes_map_id', $routesMapId)
            ->where('rmg.status', 'ACTIVE')
            ->where('tg.status', 'ACTIVE')
            ->where('u.status', 'ACTIVE')
            ->whereNull('tg.deleted_at')

            ->select([
                'tg.id as tourist_guide_id',
                'u.id as user_id',
                'u.avatar',
                'p.name as first_name',
                'p.last_name',
                'tg.years_experience'
            ])

            ->orderBy('p.name', 'asc')
            ->orderBy('p.last_name', 'asc')
            ->orderBy('u.id', 'asc')

            ->get()
            ->unique('user_id')
            ->values();

        // ==========================================
        // CONFIGURACION DE RECURSOS
        // ==========================================

        $resourcePathServer = env('APP_IS_SERVER')
            ? 'public/'
            : '';

        $defaultAvatar = asset(
            $resourcePathServer .
            'templates/cityBookHtml/images/avatar/avatar-bg.png'
        );

        $locale = app()->getLocale();

        // ==========================================
        // RESPUESTA LIGERA
        // ==========================================

        $result = [];

        foreach ($rows as $row) {

            $avatar = trim((string) ($row->avatar ?? ''));

            $avatarUrl = $defaultAvatar;

            if (
                $avatar !== '' &&
                !in_array(
                    strtolower($avatar),
                    ['nothing', 'null', 'undefined'],
                    true
                )
            ) {

                $scheme = strtolower(
                    (string) parse_url($avatar, PHP_URL_SCHEME)
                );

                if (
                    in_array($scheme, ['http', 'https'], true) &&
                    filter_var($avatar, FILTER_VALIDATE_URL)
                ) {

                    // AVATAR DE PROVEEDOR EXTERNO

                    $avatarUrl = $avatar;

                } elseif (
                    $scheme === '' &&
                    !str_starts_with($avatar, '//') &&
                    !str_contains($avatar, '..') &&
                    !str_contains($avatar, '\\')
                ) {

                    // AVATAR ALMACENADO EN YAPITA

                    $path = ltrim($avatar, '/');

                    $avatarUrl = asset(
                        str_starts_with($path, 'public/')
                            ? $path
                            : $resourcePathServer . $path
                    );
                }
            }

            $result[] = [

                'tourist_guide_id' => (int) $row->tourist_guide_id,

                'user_id' => (int) $row->user_id,

                'full_name' => trim(
                    ($row->first_name ?? '') . ' ' .
                    ($row->last_name ?? '')
                ),

                'avatar_url' => $avatarUrl,

                'years_experience' => (int) $row->years_experience,

                'profile_url' => url(
                    $locale . '/authorSingle/' . $row->user_id
                )

            ];
        }

        return $result;
    }
}
