<?php

declare(strict_types=1);

namespace App\Tests\Integration\Order;

use App\Form\Type\OrderNoteType;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\Validator\Validation;

final class OrderNoteTypeTest extends TypeTestCase
{
    #[DataProvider('provideNotes')]
    public function testItMapsSubmittedNote(
        string $submittedNote,
        ?string $expectedNote,
    ): void {
        $form = $this->factory->create(OrderNoteType::class);

        $form->submit(['note' => $submittedNote]);

        self::assertTrue($form->isSynchronized());
        self::assertSame(
            $expectedNote,
            $form->getData()['note'],
        );
    }

    public static function provideNotes(): iterable
    {
        yield 'valid note' => ['Some note', 'Some note'];
        yield 'empty note' => ['', null];
        yield 'whitespace only' => ['   ', null];
    }

    public function testItRemovesExistingNote(): void
    {
        $form = $this->factory->create(OrderNoteType::class, [
            'note' => 'Existing note',
        ]);

        $form->submit(['note' => '']);

        self::assertNull($form->getData()['note']);
    }

    protected function getExtensions(): array
    {
        return [
            new ValidatorExtension(
                Validation::createValidator()
            ),
        ];
    }
}
