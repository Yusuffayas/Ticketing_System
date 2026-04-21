<?php

namespace App\Modules\Tickets\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'uuid'          => $this->uuid,
            'ticket_number' => $this->ticket_number,
            'title'         => $this->title,
            'description'   => $this->description,
            'priority'      => $this->priority,
            'status'        => $this->status,
            'type'          => $this->type,
            'category'      => $this->whenLoaded('category', function () {
                return ['id' => $this->category->id, 'name' => $this->category->name];
            }),
            'assignee'      => $this->whenLoaded('assignee', function () {
                return ['id' => $this->assignee->id, 'name' => $this->assignee->name, 'email' => $this->assignee->email];
            }),
            'creator'       => $this->whenLoaded('creator', function () {
                return ['id' => $this->creator->id, 'name' => $this->creator->name, 'email' => $this->creator->email];
            }),
            'assigned_group' => $this->whenLoaded('assignedGroup', function () {
                return ['id' => $this->assignedGroup->id, 'name' => $this->assignedGroup->name];
            }),
            'due_at'        => $this->due_at,
            'resolved_at'   => $this->resolved_at,
            'closed_at'     => $this->closed_at,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
            'links' => [
                'self' => route('api.tickets.show', $this->uuid),
                'web'  => route('tickets.show', $this->id),
            ],
        ];
    }
}
