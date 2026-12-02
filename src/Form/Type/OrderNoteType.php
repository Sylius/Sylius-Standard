<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

final class OrderNoteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            child: 'note',
            type: TextareaType::class,
            options: [
                'required' => false,
                'empty_data' => null,
                'attr' => [
                    'maxlength' => 500,
                    'rows' => 4,
                ],
                'constraints' => [
                    new Assert\Length(max: 500),
                ],
            ]);
    }
}
