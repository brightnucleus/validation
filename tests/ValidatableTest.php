<?php

declare(strict_types=1);

namespace BrightNucleus\Validation\Tests;

use BrightNucleus\Exception\ExceptionInterface;
use BrightNucleus\Exception\ModuleExceptionTrait;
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
                    // Only ValidationException should supply ExceptionInterface.
                    throw new class ('Missing identifier') extends \DomainException implements ValidationException {
                        use ModuleExceptionTrait;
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

    public function testBlankIdentifiersThrowAValidationException(): void
    {
        self::assertFalse($this->identifier::isValid(' '));
        try {
            $this->identifier->validate(' ');
            self::fail('Expected validation to fail.');
        } catch (ValidationException $error) {
            self::assertSame('Missing identifier', $error->getMessage());
        }
    }

    public function testFailuresExposeTheModuleThroughTheBaseExceptionInterface(): void
    {
        self::assertFalse($this->identifier::isValid(null));
        try {
            $this->identifier->validate(null);
            self::fail('Expected validation to fail.');
        } catch (ExceptionInterface $error) {
            self::assertInstanceOf(ValidationException::class, $error);
            $error->setModule('orders');
            self::assertSame('orders', $error->getModule());
        }
    }
}
