<?php

declare(strict_types=1);

namespace AuStatisticalToolkit;

use InvalidArgumentException;

final class Probability
{
    private static function validate(
        array $outcomes,
        array $probabilities
    ): void {
        if (
            count($outcomes) === 0 ||
            count($outcomes) !== count($probabilities) ||
            !array_is_list($outcomes) ||
            !array_is_list($probabilities)
        ) {
            throw new InvalidArgumentException(
                'Invalid distribution.'
            );
        }

        foreach ($outcomes as $value) {
            if ((!is_int($value) && !is_float($value))
                || !is_finite((float) $value)) {
                throw new InvalidArgumentException(
                    'Invalid outcome.'
                );
            }
        }

        foreach ($probabilities as $p) {
            if ((!is_int($p) && !is_float($p))
                || !is_finite((float) $p)
                || $p < 0 || $p > 1) {
                throw new InvalidArgumentException(
                    'Invalid probability.'
                );
            }
        }

        if (abs(array_sum($probabilities) - 1.0) > 1e-9) {
            throw new InvalidArgumentException(
                'Probabilities must sum to one.'
            );
        }
    }

    public static function expectedValue(
        array $outcomes,
        array $probabilities
    ): float {
        self::validate($outcomes, $probabilities);

        $mean = 0.0;

        foreach ($outcomes as $i => $value) {
            $mean += $value * $probabilities[$i];
        }

        return $mean;
    }

    public static function variance(
        array $outcomes,
        array $probabilities
    ): float {
        $mean = self::expectedValue(
            $outcomes, $probabilities
        );

        $variance = 0.0;

        foreach ($outcomes as $i => $value) {
            $variance += $probabilities[$i]
                * ($value - $mean) ** 2;
        }

        return $variance;
    }

    public static function standardDeviation(
        array $outcomes,
        array $probabilities
    ): float {
        return sqrt(
            self::variance($outcomes, $probabilities)
        );
    }

    public static function theoreticalRtp(
        array $outcomes,
        array $probabilities,
        float $stake
    ): float {
        if (!is_finite($stake) || $stake <= 0) {
            throw new InvalidArgumentException(
                'Stake must be finite and positive.'
            );
        }

        return self::expectedValue(
            $outcomes, $probabilities
        ) / $stake * 100;
    }
}
