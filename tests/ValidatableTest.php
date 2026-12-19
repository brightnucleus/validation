<?php

declare(strict_types=1);

namespace BrightNucleus\Validation\Tests;

use BrightNucleus\Exception\DomainException;
use BrightNucleus\Exception\ExceptionInterface;
use BrightNucleus\Validation\Exception\ValidationException;
use BrightNucleus\Validation\Validatable;
use PHPUnit\Framework\TestCase;

final class ValidatableTest extends TestCase
{
    private Validatable $identifier;

    protected function setUp(): void
    {
        $this->identifier = new class implements Validatable {
            public function validate($value): string
            {
                if (!self::isValid($value)) {
                    throw new class ('Missing identifier') extends DomainException implements ValidationException {
                    };
                }

                return trim($value, ' ');
            }

            public static function isValid($value): bool
            {
                return is_string($value) && trim($value, ' ') !== '';
            }
        };
    }

    public function testValidationCanReturnANormalizedIdentifier(): void
    {
        self::assertTrue($this->identifier::isValid(' 0 '));
        self::assertSame('0', $this->identifier->validate(' 0 '));
    }

    public function testFailuresAreCatchableThroughBothContracts(): void
    {
        self::assertFalse($this->identifier::isValid(' '));
        self::assertFalse($this->identifier::isValid(null));
        try {
            $this->identifier->validate(' ');
            self::fail('Expected validation to fail.');
        } catch (ValidationException $error) {
            self::assertInstanceOf(ExceptionInterface::class, $error);
            self::assertSame('Missing identifier', $error->getMessage());
        }
    }
}
