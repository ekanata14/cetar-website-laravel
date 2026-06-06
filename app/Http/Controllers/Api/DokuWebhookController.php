<?php

namespace App\Http\Controllers\Api;

use App\Actions\Subscription\HandleDokuWebhookAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DokuWebhookController extends Controller
{
    public function handle(Request $request, HandleDokuWebhookAction $action): JsonResponse
    {
        try {
            $statusCode = $action->execute($request);

            if ($statusCode === 400) {
                return response()->json(['status' => 'unauthorized'], 400);
            }

            return response()->json(['status' => 'ok'], 200);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => 'error'], 500);
        }
    }
}
