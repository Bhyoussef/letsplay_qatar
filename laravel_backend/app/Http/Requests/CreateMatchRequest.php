<?php

namespace App\Http\Requests;

use App\Models\CategoryDuration;
use Illuminate\Foundation\Http\FormRequest;

class CreateMatchRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $durationId = $this->input('category_duration_id', $this->input('duration_id'));
        $derivedCategoryId = null;

        if ($durationId) {
            $duration = CategoryDuration::find($durationId);
            $derivedCategoryId = $duration?->category_id;
        }

        $this->merge([
            'start_at' => $this->input('start_at', $this->input('start_date')),
            'category_duration_id' => $durationId,
            'category_number_player_id' => $this->input('category_number_player_id', $this->input('number_players_id')),
            'category_id' => $this->input('category_id', $this->input('sport_id', $derivedCategoryId)),
        ]);
    }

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
