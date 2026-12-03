<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNominaSemanalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'podologo_id' => ['required', 'integer', 'exists:podologos,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'total_servicios' => ['required', 'integer', 'min:0'],
            'total_ventas' => ['required', 'numeric', 'min:0'],
            'total_comisiones' => ['required', 'numeric', 'min:0'],
            'bonos' => ['nullable', 'numeric', 'min:0'],
            'descuentos' => ['nullable', 'numeric', 'min:0'],
            'total_pagar' => ['required', 'numeric', 'min:0'],
            'estado' => ['nullable', 'string', 'in:pendiente,pagado'],
            'pagado_en' => ['nullable', 'datetime'],
        ];
    }
}
