<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Ticket;

class TicketController
{

    public function __construct(
      private Ticket $ticketModel
    ) {
    }

    /**
     * Tickets index page
     * @return void
     */
    public function index(): void
    {
        foreach ($this->ticketModel->all() as $ticket) {
            echo $ticket['id'] . ': ' . substr($ticket['content'], 0, 15) . '<br />';
        }
    }

    /**
     * Route to generate dummy tickets
     * @return void
     */
    public function generate(): void
    {
//        $this->ticketModel->seed();
        echo "Tickets generated successfully";
    }

}