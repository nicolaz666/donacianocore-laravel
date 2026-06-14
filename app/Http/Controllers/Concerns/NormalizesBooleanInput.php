<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

/**
 * DRF's BooleanField accepts string values like "true"/"false" (sent by
 * multipart/form-data requests), but Laravel's `boolean` validation rule
 * only accepts true, false, 0, 1, '0', '1'. Normalize before validating
 * so the contract matches what the frontend (donareact) sends via FormData.
 */
trait NormalizesBooleanInput
{
    protected function normalizeBooleanInput(Request $request, string ...$fields): void
    {
        $replace = [];

        foreach ($fields as $field) {
            if (! $request->has($field)) {
                continue;
            }

            $value = $request->input($field);

            if (is_string($value)) {
                $lower = strtolower($value);

                if (in_array($lower, ['true', '1'], true)) {
                    $replace[$field] = true;
                } elseif (in_array($lower, ['false', '0'], true)) {
                    $replace[$field] = false;
                }
            }
        }

        if ($replace !== []) {
            $request->merge($replace);
        }
    }
}
