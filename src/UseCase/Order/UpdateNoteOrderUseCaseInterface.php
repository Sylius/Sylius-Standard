<?php

declare(strict_types=1);

namespace App\UseCase\Order;

use App\Entity\Order\Order;

interface UpdateNoteOrderUseCaseInterface
{
    public function handle(Order $order): void;
}
