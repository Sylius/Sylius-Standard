<?php

declare(strict_types=1);

namespace App\Twig\Component;

use App\Entity\Order\Order;
use App\Form\Type\OrderNoteType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'app:admin:order:note',
    template: 'admin/order/note.html.twig'
)]
final class OrderNoteComponent
{
    public Order $order;

    public function __construct(
        private readonly FormFactoryInterface $formFactory,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function getForm(): FormView
    {
        return $this->formFactory->create(
            OrderNoteType::class,
            ['note' => $this->order->getNote()],
            [
                'method' => 'POST',
                'action' => $this->urlGenerator->generate(
                    'app_admin_order_note_update',
                    ['id' => $this->order->getId()]
                ),
            ],
        )->createView();
    }
}
