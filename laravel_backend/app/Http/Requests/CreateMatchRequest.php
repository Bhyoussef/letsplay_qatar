<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMatchRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'playground_id'             => 'required|exists:playgrounds,id',
            'category_id'               => 'required|exists:categories,id',
            'category_duration_id'      => 'required|exists:category_durations,id',
            'category_number_player_id' => 'required|exists:category_player_counts,id',
            'type'                      => 'required|in:public,private',
            'start_at'                  => 'required|date|after:now',
            'price'                     => 'nullable|numeric|min:0',
        ];
    }
}
