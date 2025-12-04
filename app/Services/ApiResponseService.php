<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;


class ApiResponseService
{

    /**
     * Return a successful JSON response.
     *
     * @param mixed $data Optional response data.
     * @param string $message Success message.
     * @param int $status HTTP status code (default: 200).
     * @return JsonResponse
     */

    public static function success($data = null, $message = 'Success', $status = 200)
    {
        $response = [
            'status' => true,
            'message' => $message,
        ];

        if (!empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }


    /**
     * Return an error JSON response.
     *
     * @param string $message Error message.
     * @param mixed $error Optional error details.
     * @param int $status HTTP status code (default: 400).
     * @return JsonResponse
     */

    public static function error($message = 'Error', $error = null, $status = 400)
    {

        $response = [
            'status' => false,
            'message' => $message,
        ];

        if (!empty($error)) {
            $response['error'] = $error;
        }

        return response()->json($response, $status);
    }
}

?>