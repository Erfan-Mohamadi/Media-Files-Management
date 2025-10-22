<?php

namespace Modules\Core\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModelCannotBeDeletedException extends Exception
{
    public function render(Request $request)
    {
        $code = $this->getCode();
        if ($code == 0) {
            $code = Response::HTTP_CONFLICT;
        }

        if ($request->wantsJson()) {
            return response()->error($this->getMessage(), $code);
        }

        return redirect()->back()
            ->with('error', $this->getMessage());
    }
}
