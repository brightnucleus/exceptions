<?php

/**
 * Exceptions Test
 *
 * @package   BrightNucleus\Exception
 * @author    Alain Schlesser <alain.schlesser@gmail.com>
 * @license   MIT
 * @link      http://www.brightnucleus.com/
 * @copyright 2015-2016 Alain Schlesser, Bright Nucleus
 */

namespace BrightNucleus\Exception;

use BrightNucleus\Exception\Tests\TestCase;

/**
 * Class ExceptionsTest
 *
 * @since   0.1.0
 *
 * @package BrightNucleus\Exception
 * @author  Alain Schlesser <alain.schlesser@gmail.com>
 */
class ExceptionsTest extends TestCase
{
    /**
     * @dataProvider exceptionsCreationDataProvider
     * @param class-string<\Exception> $class
     * @param class-string<\Exception> $parent
     * @param class-string<\Exception> $family
     */
    public function testExceptionsCreation(string $class, string $parent, string $family): void
    {
        $previous = new \Exception('Original failure');
        $exception = new $class('Invalid input', 42, $previous);

        self::assertSame($parent, get_parent_class($exception));
        self::assertInstanceOf($family, $exception);
        self::assertInstanceOf(ExceptionInterface::class, $exception);
        self::assertSame('', $exception->getModule());
        $exception->setModule('example');

        try {
            throw $exception;
        } catch (ExceptionInterface $caught) {
            self::assertSame($exception, $caught);
            self::assertSame('example', $caught->getModule());
            self::assertSame('Invalid input', $caught->getMessage());
            self::assertSame(42, $caught->getCode());
            self::assertSame($previous, $caught->getPrevious());
        }
    }

    public static function exceptionsCreationDataProvider(): array
    {
        return [
            [BadFunctionCallException::class, \BadFunctionCallException::class, \LogicException::class],
            [BadMethodCallException::class, \BadMethodCallException::class, \LogicException::class],
            [DomainException::class, \DomainException::class, \LogicException::class],
            [InvalidArgumentException::class, \InvalidArgumentException::class, \LogicException::class],
            [LengthException::class, \LengthException::class, \LogicException::class],
            [LogicException::class, \LogicException::class, \LogicException::class],
            [OutOfRangeException::class, \OutOfRangeException::class, \LogicException::class],
            [OutOfBoundsException::class, \OutOfBoundsException::class, \RuntimeException::class],
            [OverflowException::class, \OverflowException::class, \RuntimeException::class],
            [RangeException::class, \RangeException::class, \RuntimeException::class],
            [RuntimeException::class, \RuntimeException::class, \RuntimeException::class],
            [UnderflowException::class, \UnderflowException::class, \RuntimeException::class],
            [UnexpectedValueException::class, \UnexpectedValueException::class, \RuntimeException::class],
        ];
    }

    public function testSetModule(): void
    {
        $exception = new RuntimeException();
        $exception->setModule('a_module_name');

        try {
            throw $exception;
        } catch (\Exception $caught) {
            self::assertInstanceOf(ExceptionInterface::class, $caught);
            self::assertSame('a_module_name', $caught->getModule());
        }
    }
}
