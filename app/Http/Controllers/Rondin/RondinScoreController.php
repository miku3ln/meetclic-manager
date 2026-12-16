<?php

namespace App\Http\Controllers\Rondin;

use App\Http\Controllers\MyBaseController;
use App\Models\Rondin\RondinScore;
use App\Support\ApiResponse;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
class RondinScoreController extends MyBaseController
{


    public function getRondinScoreData(Request $request)
    {
        $dataPost = $request->all();
        $model = new RondinScore();
        $result = $model->getRondinScoreData($dataPost);
        return Response::json(
            $result
        );
    }

}
