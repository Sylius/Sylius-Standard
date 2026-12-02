<?php

declare(strict_types=1);

namespace App\UseCase\Order;

use App\Entity\Order\Order;
use App\Form\Type\OrderNoteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Webmozart\Assert\Assert;

final readonly class UpdateNoteOrderUseCase implements UpdateNoteOrderUseCaseInterface
{
    public function __construct(
        private FormFactoryInterface $formFactory,
        private EntityManagerInterface $entityManager,
        private RequestStack $requestStack,
        private TranslatorInterface $translator,
    ) {
    }

    public function handle(Order $order): void
    {
        $form = $this->formFactory->create(
            type: OrderNoteType::class,
            data: ['note' => $order->getNote()],
        );

        $request = $this->requestStack->getCurrentRequest();

        $form->handleRequest($request);
        $flashBag = $this->getFlashBag();

        if ($form->isSubmitted() && $form->isValid()) {
            $order->setNote($form->getData()['note']);
            $this->entityManager->flush();
            $flashBag->add('success', $this->translator->trans('order.note.saved'));
        } else {
            $flashBag->add('error', $this->translator->trans('order.note.invalid'));
        }
    }

    private function getFlashBag(): FlashBagInterface
    {
        $session = $this->requestStack->getSession();
        Assert::isInstanceOf($session, FlashBagAwareSessionInterface::class);

        return $session->getFlashBag();
    }
}
