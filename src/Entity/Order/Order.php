<?php

declare(strict_types=1);

namespace App\Entity\Order;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\Order as BaseOrder;
use Sylius\MolliePlugin\Entity\AbandonedEmailOrderTrait;
use Sylius\MolliePlugin\Entity\MolliePaymentIdOrderTrait;
use Sylius\MolliePlugin\Entity\OrderInterface;
use Sylius\MolliePlugin\Entity\QRCodeOrderTrait;
use Sylius\MolliePlugin\Entity\RecurringOrderTrait;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'sylius_order')]
class Order extends BaseOrder implements OrderInterface
{
    use MolliePaymentIdOrderTrait;
    use QRCodeOrderTrait;
    use RecurringOrderTrait;
    use AbandonedEmailOrderTrait;

    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    #[Groups(['sylius:admin:order:index', 'sylius:admin:order:show'])]
    #[Assert\Length(max: 500, groups: ['sylius'])]
    private ?string $note = null;

    /**
     * @return mixed
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * @param mixed $note
     */
    public function setNote(?string $note): void
    {
        $this->note = $note;
    }
}
