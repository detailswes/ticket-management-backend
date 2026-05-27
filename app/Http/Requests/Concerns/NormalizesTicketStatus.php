<?php

namespace App\Http\Requests\Concerns;

use App\Support\StatusNormalizer;

trait NormalizesTicketStatus
{
    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => StatusNormalizer::normalize($this->input('status')),
            ]);
        }
    }
}
