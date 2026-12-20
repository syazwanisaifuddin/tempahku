<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BusinessHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'days' => ['required', 'array', 'size:7'],
            'days.*.is_open' => ['nullable', 'boolean'],
            'days.*.opens_at' => ['nullable', 'date_format:H:i'],
            'days.*.closes_at' => ['nullable', 'date_format:H:i'],
            'days.*.break_starts_at' => ['nullable', 'date_format:H:i', 'required_with:days.*.break_ends_at'],
            'days.*.break_ends_at' => ['nullable', 'date_format:H:i', 'required_with:days.*.break_starts_at'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                foreach ((array) $this->input('days', []) as $day => $row) {
                    if (empty($row['is_open'])) {
                        continue;
                    }

                    $open = $row['opens_at'] ?? null;
                    $close = $row['closes_at'] ?? null;

                    if (! $open || ! $close) {
                        $validator->errors()->add("days.$day.opens_at", 'Opening and closing times are required on open days.');

                        continue;
                    }

                    if ($open >= $close) {
                        $validator->errors()->add("days.$day.closes_at", 'Closing time must be after opening time.');
                    }

                    $bs = $row['break_starts_at'] ?? null;
                    $be = $row['break_ends_at'] ?? null;

                    if ($bs && $be && ($bs >= $be || $bs < $open || $be > $close)) {
                        $validator->errors()->add("days.$day.break_ends_at", 'Break must be within opening hours and end after it starts.');
                    }
                }
            },
        ];
    }
}
