<?php

namespace App\Modules\Tickets\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTicketRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'priority'            => ['required', 'in:low,medium,high,critical'],
            'type'                => ['required', 'in:incident,request,problem,change'],
            'category_id'         => ['nullable', 'exists:ticket_categories,id'],
            'subcategory_id'      => ['nullable', 'exists:ticket_categories,id'],
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
            'assigned_to_group_id' => ['nullable', 'exists:user_groups,id'],
        ];
    }
}
