<?php

namespace App\Http\Requests;

use App\Models\TicketType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TicketTypeRequest extends FormRequest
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
        // When editing, the total can't drop below seats already sold or held.
        $reserved = 0;
        if ($ticketType = $this->route('ticketType')) {
            $reserved = (int) TicketType::withReservedQuantity()->find($ticketType->id)->reserved_quantity;
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'total_quantity' => ['required', 'integer', 'min:'.max(1, $reserved)],
            'max_per_order' => ['required', 'integer', 'min:1', 'lte:total_quantity'],
        ];
    }

    /**
     * The form takes rupees; the database stores paise.
     */
    public function validatedInPaise(): array
    {
        $data = $this->validated();
        $data['price'] = $data['price'] * 100;

        return $data;
    }
}
