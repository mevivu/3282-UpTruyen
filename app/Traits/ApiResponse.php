<?php

namespace App\Traits;

use Closure;
use Exception;
use Illuminate\Support\Facades\DB;

trait ApiResponse
{
    public function handleApiResponse(
        Closure $storeFunction,
        ?Closure $transformResponse = null,
        string $successMessage = 'success',
        string $errorMessage = 'fail',
        int $successStatusCode = 200,
        int $errorStatusCode = 400
    ) {
        DB::beginTransaction();

        try {
            $response = $storeFunction();

            if ($response) {
                DB::commit();

                // Nếu có transform function thì sử dụng, không thì thôi
                $data = $transformResponse ? $transformResponse($response) : null;

                return response()->json([
                    'status' => $successStatusCode,
                    'message' => __($successMessage),
                    'data' => $data
                ], $successStatusCode);
            }

            DB::rollback();
            return response()->json([
                'status' => $errorStatusCode,
                'message' => __($errorMessage)
            ], $errorStatusCode);
        } catch (Exception $e) {
            DB::rollback();
            $this->logError("Error during API operation", $e);
            return response()->json([
                'status' => $errorStatusCode,
                'message' => $e->getMessage()
            ], $errorStatusCode);
        }
    }
}
