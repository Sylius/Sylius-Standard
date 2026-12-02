<?php

declare(strict_types=1);

namespace App\Tests\Integration\Order;

use App\Entity\Order\Order;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class OrderNoteValidationTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator()
        ;
    }

    public function testItAllowsAddingNoteWithCorrectLength(): void
    {
        $order = new Order();
        $order->setNote('Lorem ipsum dolor sit amet.');

        $constraints = $this->validator->validate($order, groups: ['sylius']);
        self::assertEquals(0, $constraints->count());
    }

    public function testItAllowsAddingEmptyNote(): void
    {
        $order = new Order();
        $order->setNote(null);

        $constraints = $this->validator->validate($order, groups: ['sylius']);
        self::assertEquals(0, $constraints->count());
    }

    public function testItDoesNotAllowAddingNoteExceedingLimit(): void
    {
        $note = <<<NOTE
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus in sem ac leo faucibus hendrerit accumsan vitae
        justo. Aliquam faucibus vel orci et sagittis. Nullam vel sapien vitae mi rhoncus tristique et id lectus. Nulla
        egestas orci non sodales auctor. Donec id ante pulvinar, porttitor mauris eget, sagittis metus. Aenean sit amet
        leo sapien. Ut ac tortor elit. Donec fermentum sapien sit amet velit semper bibendum.

        Cras ut nisi eget mi iaculis vulputate. Phasellus ultricies nulla nec odio iaculis, at pellentesque tortor eget.
        NOTE;

        $order = new Order();
        $order->setNote($note);

        $constraints = $this->validator->validate($order, groups: ['sylius']);
        self::assertEquals(1, $constraints->count());
    }

    public function testItOmitsValidationIfIncorrectGroupAssigned(): void
    {
        $note = <<<NOTE
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus in sem ac leo faucibus hendrerit accumsan vitae
        justo. Aliquam faucibus vel orci et sagittis. Nullam vel sapien vitae mi rhoncus tristique et id lectus. Nulla
        egestas orci non sodales auctor. Donec id ante pulvinar, porttitor mauris eget, sagittis metus. Aenean sit amet
        leo sapien. Ut ac tortor elit. Donec fermentum sapien sit amet velit semper bibendum.

        Cras ut nisi eget mi iaculis vulputate. Phasellus ultricies nulla nec odio iaculis, at pellentesque tortor eget.
        NOTE;

        $order = new Order();
        $order->setNote($note);

        $constraints = $this->validator->validate($order);
        self::assertEquals(0, $constraints->count());
    }
}
