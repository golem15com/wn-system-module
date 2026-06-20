<?php
declare(strict_types=1);

/**
 * Vendored from dms/phpunit-arraysubset-asserts (MIT).
 *
 * MIT License — Copyright (c) 2019 Rafael Dohms
 * https://github.com/rdohms/phpunit-arraysubset-asserts
 *
 * Vendored into golem15com/wn-system-module to de-risk the (now dead) transient
 * dms/phpunit-arraysubset-asserts dev dependency: no stable upstream tag supports
 * PHPUnit 11 and the pieterocp dev branch is 404. The ArraySubset constraint here
 * is adapted to PHPUnit 11 Constraint signatures (see Constraint/ArraySubset.php).
 * Namespace kept identical so the sole consumer (tests/classes/ImageResizerTest.php)
 * needs no edit. See tests/concerns/arraysubset/LICENSE for the full MIT text.
 */

namespace DMS\PHPUnitExtensions\ArraySubset;

use ArrayAccess;
use DMS\PHPUnitExtensions\ArraySubset\Constraint\ArraySubset;
use Exception;
use InvalidArgumentException;
use PHPUnit\Framework\Assert as PhpUnitAssert;
use PHPUnit\Framework\ExpectationFailedException;
use function is_array;

trait ArraySubsetAsserts
{
    /**
     * Asserts that an array has a specified subset.
     *
     * @param array|ArrayAccess|mixed[] $subset
     * @param array|ArrayAccess|mixed[] $array
     *
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public static function assertArraySubset($subset, $array, bool $checkForObjectIdentity = false, string $message = ''): void
    {
        if (! (is_array($subset) || $subset instanceof ArrayAccess)) {
            throw new InvalidArgumentException(
                'Argument #1 ($subset) of assertArraySubset() must be array or ArrayAccess'
            );
        }
        if (! (is_array($array) || $array instanceof ArrayAccess)) {
            throw new InvalidArgumentException(
                'Argument #2 ($array) of assertArraySubset() must be array or ArrayAccess'
            );
        }
        $constraint = new ArraySubset($subset, $checkForObjectIdentity);
        PhpUnitAssert::assertThat($array, $constraint, $message);
    }
}
