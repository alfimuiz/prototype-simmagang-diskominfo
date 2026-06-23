<?php

namespace App\Helpers;

class GpsDistance
{
    private const EARTH_RADIUS_IN_METERS = 6371000;

    public static function calculateInMeters(
        float $fromLatitude,
        float $fromLongitude,
        float $toLatitude,
        float $toLongitude,
    ): int {
        $fromLat = deg2rad($fromLatitude);
        $toLat = deg2rad($toLatitude);
        $deltaLat = deg2rad($toLatitude - $fromLatitude);
        $deltaLong = deg2rad($toLongitude - $fromLongitude);

        $angle = sin($deltaLat / 2) ** 2
            + cos($fromLat) * cos($toLat) * sin($deltaLong / 2) ** 2;

        $distance = 2 * self::EARTH_RADIUS_IN_METERS * atan2(sqrt($angle), sqrt(1 - $angle));

        return (int) round($distance);
    }

    public static function isWithinRadius(int $distanceInMeters, int $radiusInMeters): bool
    {
        return $distanceInMeters <= $radiusInMeters;
    }
}
