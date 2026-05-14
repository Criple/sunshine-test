<?php

namespace App\Exceptions;

use App\Http\Resources\ResponseResource;
use App\Services\DTO\ResponseDTO;
use Exception;
use Illuminate\Http\Request;

class ApiException extends Exception
{

    /**
     * Render the exception as an JSON response.
     */
    public function render(Request $request): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                false,
                $this->getCode(),
                ['error' => $this->getMessage()]
            )
        );
    }

}
