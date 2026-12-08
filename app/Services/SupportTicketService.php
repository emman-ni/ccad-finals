<?php

namespace App\Services;

use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupportTicketService
{
    public function all(): Collection
    {
        return SupportTicket::with(['employee.department', 'technician', 'category'])->get();
    }

    public function find(SupportTicket $ticket): SupportTicket
    {
        return $ticket->load(['employee.department', 'technician', 'category']);
    }

    public function create(array $attributes): SupportTicket
    {
        return DB::transaction(function () use ($attributes): SupportTicket {
            $this->sanitizeTextAttributes($attributes);
            unset($attributes['resolved_at']);

            if (($attributes['ticket_status'] ?? null) === SupportTicket::STATUS_RESOLVED) {
                $attributes['resolved_at'] = now();
            }

            return SupportTicket::create($attributes);
        });
    }

    public function update(SupportTicket $ticket, array $attributes): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $attributes): SupportTicket {
            if ($ticket->ticket_status === SupportTicket::STATUS_CLOSED) {
                throw ValidationException::withMessages([
                    'ticket_status' => 'Closed tickets cannot be edited.',
                ]);
            }

            $this->sanitizeTextAttributes($attributes);
            unset($attributes['resolved_at']);

            $status = $attributes['ticket_status'] ?? $ticket->ticket_status;
            if ($status === SupportTicket::STATUS_RESOLVED && $ticket->resolved_at === null) {
                $attributes['resolved_at'] = now();
            }

            $ticket->update($attributes);

            return $ticket;
        });
    }

    public function delete(SupportTicket $ticket): bool
    {
        return DB::transaction(function () use ($ticket): bool {
            if ($ticket->ticket_status === SupportTicket::STATUS_CLOSED) {
                throw ValidationException::withMessages([
                    'ticket_status' => 'Closed tickets cannot be deleted.',
                ]);
            }

            return (bool) $ticket->delete();
        });
    }

    private function sanitizeTextAttributes(array &$attributes): void
    {
        foreach (['ticket_description', 'resolution_notes'] as $attribute) {
            if (array_key_exists($attribute, $attributes)) {
                $attributes[$attribute] = $attributes[$attribute] === null
                    ? null
                    : strip_tags($attributes[$attribute]);
            }
        }
    }
}
