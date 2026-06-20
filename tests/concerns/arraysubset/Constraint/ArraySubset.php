<?php
declare(strict_types=1);

/**
 * Vendored from dms/phpunit-arraysubset-asserts (MIT).
 *
 * MIT License — Copyright (c) 2019 Rafael Dohms
 * https://github.com/rdohms/phpunit-arraysubset-asserts
 *
 * Adapted to PHPUnit 11 Constraint base signatures:
 *   - evaluate(mixed $other, ...): ?bool          (widened $other -> mixed)
 *   - toString(bool $exportObjects = false): string  (added $exportObjects param)
 *   - fail(mixed $other, string $description, ?ComparisonFailure ...): never  (typed + never return)
 *   - failureDescription(mixed $other): string    (widened $other -> mixed)
 * The matcher core (array_replace_recursive strict/loose compare) is byte-identical
 * to the canonical v0.5.0 source; the failure-path rendering is re-adapted for the
 * PHPUnit 11 API removals (exporter() instance method -> static PHPUnit\Util\Exporter,
 * Phar ComparisonFailure fallback omitted — Composer/non-Phar install only).
 * MIT attribution retained.
 */

namespace DMS\PHPUnitExtensions\ArraySubset\Constraint;

use ArrayAccess;
use ArrayObject;
use PHPUnit\Framework\Constraint\Constraint;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Util\Exporter;
use SebastianBergmann\Comparator\ComparisonFailure;
use SebastianBergmann\RecursionContext\InvalidArgumentException;
use Traversable;
use function array_replace_recursive;
use function is_array;
use function iterator_to_array;
use function var_export;

/**
 * Constraint that asserts that the array it is evaluated for has a specified subset.
 *
 * Uses array_replace_recursive() to check if a key value subset is part of the
 * subject array.
 */
final class ArraySubset extends Constraint
{
    /**
     * @var iterable|mixed[]
     */
    private $subset;
    /**
     * @var bool
     */
    private $strict;

    /**
     * @param mixed[] $subset
     */
    public function __construct(iterable $subset, bool $strict = false)
    {
        $this->strict = $strict;
        $this->subset = $subset;
    }

    /**
     * Evaluates the constraint for parameter $other
     *
     * If $returnResult is set to false (the default), an exception is thrown
     * in case of a failure. null is returned otherwise.
     *
     * If $returnResult is true, the result of the evaluation is returned as
     * a boolean value instead: true in case of success, false in case of a
     * failure.
     *
     * @param mixed[]|ArrayAccess $other
     * @return mixed[]|null|bool
     *
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     */
    public function evaluate(mixed $other, string $description = '', bool $returnResult = false): ?bool
    {
        //type cast $other & $this->subset as an array to allow
        //support in standard array functions.
        $other        = $this->toArray($other);
        $this->subset = $this->toArray($this->subset);
        $patched      = array_replace_recursive($other, $this->subset);
        if ($this->strict) {
            $result = $other === $patched;
        } else {
            $result = $other == $patched;
        }
        if ($returnResult) {
            return $result;
        }
        if ($result) {
            return null;
        }

        $f = new ComparisonFailure(
            $patched,
            $other,
            var_export($patched, true),
            var_export($other, true)
        );
        $this->fail($other, $description, $f);
    }

    /**
     * Throws an exception for the given compared value and test description.
     *
     * Overridden with the PHPUnit 11 base signature ($description typed string,
     * `never` return type) so a strict signature check passes.
     *
     * @throws ExpectationFailedException
     */
    protected function fail(mixed $other, string $description, ?ComparisonFailure $comparisonFailure = null): never
    {
        parent::fail($other, $description, $comparisonFailure);
    }

    /**
     * Returns a string representation of the constraint.
     *
     * @throws InvalidArgumentException
     */
    public function toString(bool $exportObjects = false): string
    {
        return 'has the subset ' . Exporter::export($this->subset);
    }

    /**
     * Returns the description of the failure
     *
     * The beginning of failure messages is "Failed asserting that" in most
     * cases. This method should return the second part of that sentence.
     *
     * @param mixed $other evaluated value or object
     *
     * @throws InvalidArgumentException
     */
    protected function failureDescription(mixed $other): string
    {
        return 'an array ' . $this->toString();
    }

    /**
     * @param mixed[]|iterable $other
     *
     * @return mixed[]
     */
    private function toArray(iterable $other): array
    {
        if (is_array($other)) {
            return $other;
        }
        if ($other instanceof ArrayObject) {
            return $other->getArrayCopy();
        }
        if ($other instanceof Traversable) {
            return iterator_to_array($other);
        }
        // Keep BC even if we know that array would not be the expected one
        return (array) $other;
    }
}
