<?php

namespace App\Http\Requests;

use App\Models\Salle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà protégé par le middleware role:admin
    }

    public function rules(): array
    {
        $id = $this->route('salle')?->id;

        return [
            'batiment' => ['required', 'string', 'max:50'],
            'numero' => [
                'required', 'string', 'max:20',
                Rule::unique('salles', 'numero')
                    ->where('batiment', $this->input('batiment'))
                    ->ignore($id),
            ],
            'type' => ['required', Rule::in(array_keys(Salle::TYPES))],
            'etage' => ['required', 'integer', 'between:-2,30'],
            'capacite' => ['required', 'integer', 'min:1', 'max:500'],
            'departement_id' => ['nullable', 'integer', 'exists:departements,id'],
            'equipements' => ['nullable', 'array'],
            'equipements.*' => ['string', Rule::in(Salle::EQUIPEMENTS)],
        ];
    }

    public function messages(): array
    {
        return [
            'numero.unique' => 'Cette salle existe déjà dans ce bâtiment.',
        ];
    }
}
