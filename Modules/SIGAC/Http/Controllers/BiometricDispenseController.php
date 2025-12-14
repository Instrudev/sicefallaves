<?php

namespace Modules\SIGAC\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\SIGAC\Http\Requests\BiometricAuthRequest;
use Modules\SIGAC\Http\Requests\DispenseConfirmRequest;
use Modules\SIGAC\Http\Requests\KeyReturnRequest;
use Modules\SIGAC\Services\KeyDispenseService;

class BiometricDispenseController extends Controller
{
    public function __construct(private KeyDispenseService $keyDispenseService)
    {
    }

    public function authenticate(BiometricAuthRequest $request)
    {
        $result = $this->keyDispenseService->authenticateAndDispense($request->input('biometric_code'));

        $status = $result['authorized'] ? 200 : 403;

        return response()->json($result, $status);
    }

    public function confirm(DispenseConfirmRequest $request)
    {
        $data = $request->validated();
        $result = $this->keyDispenseService->confirmDispense($data['key_id'], $data['slot_id']);

        $status = $result['confirmed'] ? 200 : 409;

        return response()->json($result, $status);
    }

    public function returnKey(KeyReturnRequest $request)
    {
        $data = $request->validated();
        $result = $this->keyDispenseService->returnKey($data['biometric_code'], $data['key_id'], $data['slot_id']);

        $status = $result['returned'] ? 200 : 409;

        return response()->json($result, $status);
    }
}
