<?php

declare(strict_types=1);

namespace App\Controller\Order;

use App\Entity\Order\Order;
use App\UseCase\Order\UpdateNoteOrderUseCaseInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AsController]
#[Route(
    '/admin/orders/{id}/note',
    name: 'app_admin_order_note_update',
    methods: ['POST']
)]
#[IsGranted('ROLE_ADMINISTRATION_ACCESS')]
final class OrderNoteUpdateController extends AbstractController
{
    public function __construct(private readonly UpdateNoteOrderUseCaseInterface $updateNoteOrderUseCase)
    {
    }

    public function __invoke(
        Order $order,
        Request $request
    ): Response {
        $this->updateNoteOrderUseCase->handle($order, $request);

        return $this->redirectToRoute(
            'sylius_admin_order_show',
            ['id' => $order->getId()]
        );
    }
}
