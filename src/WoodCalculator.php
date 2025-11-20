<?php

namespace Asaya\WoodSculptureTools;

class WoodCalculator
{
    /**
     * Wood densities in kg/m³
     */
    public const WOOD_DENSITY = [
        'oak' => 750,
        'pine' => 500,
        'walnut' => 650,
        'maple' => 700,
        'cherry' => 580,
        'basswood' => 420,
        'mahogany' => 540,
        'birch' => 670,
        'ash' => 680,
        'linden' => 530,
    ];

    /**
     * Calculate wood volume in cubic meters
     */
    public function volume(float $lengthCm, float $widthCm, float $heightCm): float
    {
        return ($lengthCm * $widthCm * $heightCm) / 1000000;
    }

    /**
     * Estimate wood weight in kg
     */
    public function weight(float $volumeM3, float $densityKgM3 = 650): float
    {
        return $volumeM3 * $densityKgM3;
    }

    /**
     * Estimate drying time in months
     */
    public function dryingTimeMonths(float $thicknessCm): int
    {
        return (int) round($thicknessCm / 2.54 * 12);
    }

    /**
     * Calculate material cost
     */
    public function materialCost(float $volumeM3, float $pricePerM3): float
    {
        return $volumeM3 * $pricePerM3;
    }

    /**
     * Get density for wood type
     */
    public function getDensity(string $woodType): ?int
    {
        return self::WOOD_DENSITY[strtolower($woodType)] ?? null;
    }
}