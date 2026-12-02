<?php

namespace App\Tests\Unit\UseCase\Order;

use App\Entity\Order\Order;
use App\UseCase\Order\UpdateNoteOrderUseCase;
use App\UseCase\Order\UpdateNoteOrderUseCaseInterface;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class UpdateNoteOrderUseCaseTest extends TestCase
{
    private FormFactoryInterface $formFactory;
    private EntityManagerInterface $entityManager;
    private RequestStack $requestStack;
    private TranslatorInterface $translator;
    private FormInterface $orderNoteType;
    private FlashBagAwareSessionInterface $session;
    private FlashBagInterface $flashBag;

    private UpdateNoteOrderUseCaseInterface $sut;

    protected function setUp(): void
    {
        parent::setUp();
        $this->formFactory = $this->createMock(FormFactoryInterface::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->requestStack = $this->createMock(RequestStack::class);
        $this->translator = $this->createMock(TranslatorInterface::class);
        $this->orderNoteType = $this->createMock(FormInterface::class);
        $this->session = $this->createMock(FlashBagAwareSessionInterface::class);
        $this->flashBag = $this->createMock(FlashBagInterface::class);
        $this->sut = new UpdateNoteOrderUseCase(
            formFactory: $this->formFactory,
            entityManager: $this->entityManager,
            requestStack: $this->requestStack,
            translator: $this->translator,
        );
    }

    public function testItSavesNoteOnCorrectDataSent(): void
    {
        // Arrange
        $note = 'Lorem ipsum dolor sit amet.';

        $this->formFactory
            ->expects($this->once())
            ->method('create')->willReturn($this->orderNoteType)
        ;

        $this->requestStack
            ->expects($this->once())
            ->method('getCurrentRequest')
            ->willReturn(new Request())
        ;

        $this->requestStack
            ->method('getSession')
            ->willReturn($this->session)
        ;

        $this->session
            ->expects($this->once())
            ->method('getFlashBag')
            ->willReturn($this->flashBag)
        ;

        $this->translator
            ->expects($this->once())
            ->method('trans')
            ->with('order.note.saved')
            ->willReturn('Note saved')
        ;

        $this->orderNoteType
            ->method('isSubmitted')
            ->willReturn(true)
        ;

        $this->orderNoteType
            ->method('isValid')
            ->willReturn(true)
        ;

        $this->orderNoteType
            ->method('getData')
            ->willReturn(['note' => $note])
        ;

        $this->flashBag
            ->expects($this->once())
            ->method('add')
            ->with('success', 'Note saved')
        ;

        $this->entityManager
            ->expects($this->once())
            ->method('flush')
        ;

        $order = new Order();

        // Act
        $this->sut->handle($order);

        // Assert
        self::assertEquals($note, $order->getNote());
    }
}
