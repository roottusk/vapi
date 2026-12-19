<?php

namespace App\Http\Middleware\Lab;

trait RejectUnless
{
    protected function reject(string $cause, int $status = 403)
    {
        return response()->json([
            'success' => 'false',
            'cause' => $cause,
        ], $status);
    }
}
