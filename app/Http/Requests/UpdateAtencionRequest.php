<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAtencionRequest extends FormRequest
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
            'paciente_id' => ['required', 'integer', 'exists:pacientes,id'],
            'fecha' => ['required', 'date_format:Y-m-d\TH:i:s'],
            'total' => ['required', 'numeric', 'min:0'],
            'metodo_pago' => ['nullable', 'string', 'in:efectivo,tarjeta,transferencia'],
            'estado' => ['nullable', 'string', 'in:completada,pendiente,cancelada'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }
}
