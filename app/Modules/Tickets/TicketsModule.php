<?php

namespace App\Modules\Tickets;

use App\Core\BaseModule;

class TicketsModule extends BaseModule
{
    public function boot(): void
    {
        // Register TicketObserver when model resolves
    }
}
