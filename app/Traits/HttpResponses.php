<?php

namespace App\Traits;

trait HttpResponses
{

    /**
     * Return a success response as a JSON object.
     *
     * @param mixed $data Data to be included in the response
     * @param string $message Message to be included in the response
     * @param int $code HTTP status code for the response
     * @return \Illuminate\Http\JsonResponse JSON response with status, message, and data
     */
    protected function success($data = "", $message = "", $code = 200)
    {
        return response()->json(['status' => true, "message" => $message, "data" => $data], $code);
    }

    /**
     * Responds with an error message in JSON format.
     *
     * @param mixed $data The data included in the response.
     * @param string $message The error message.
     * @param int $code The HTTP status code for the response. Default is 301.
     * @return \Illuminate\Http\JsonResponse The JSON response containing the error details.
     */
    protected function error($data = "", $message = "", $code = 301)
    {
        return response()->json(['status' => false, "message" => $message, "data" => $data], $code);
    }

}
