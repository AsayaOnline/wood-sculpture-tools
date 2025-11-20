# Wood Sculpture Tools

PHP library for wood carvers and sculptors. Calculate volume, weight, drying time and material costs.

## Installation

composer require asaya/wood-sculpture-tools

## Usage

<?php
require 'vendor/autoload.php';

use Asaya\WoodSculptureTools\WoodCalculator;

$calculator = new WoodCalculator();

// Calculate volume of a wood block (in cm)
$volume = $calculator->volume(100, 50, 30);
echo "Volume: " . $volume . " m³\n";

// Calculate weight (oak wood)
$weight = $calculator->weight($volume, 750);
echo "Weight: " . $weight . " kg\n";

// Estimate drying time for 10cm thick wood
$months = $calculator->dryingTimeMonths(10);
echo "Drying time: " . $months . " months\n";

// Calculate material cost
$cost = $calculator->materialCost($volume, 500);
echo "Cost: " . $cost . " EUR\n";

## Wood Density Reference (kg/m³)

- Oak: 750
- Maple: 700
- Ash: 680
- Birch: 670
- Walnut: 650
- Cherry: 580
- Mahogany: 540
- Linden: 530
- Pine: 500
- Basswood: 420

## About

Created by Asaya - Professional Wood Sculptor

Website: https://www.asayasculpture.com

## License

MIT License