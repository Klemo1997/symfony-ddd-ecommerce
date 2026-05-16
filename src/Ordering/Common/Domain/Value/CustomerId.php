<?php

declare(strict_types=1);

namespace App\Ordering\Common\Domain\Value;

use Ramsey\Uuid\Uuid;

final readonly class CustomerId
{
    private function __construct(
        private string $value
    ) {
        assert(Uuid::isValid($this->value), 'Invalid UUID value: ' . $this->value);
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
