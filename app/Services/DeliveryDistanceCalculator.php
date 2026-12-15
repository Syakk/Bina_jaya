<?php

namespace App\Services;

class DeliveryDistanceCalculator
{
    public function kilometers(float $originLatitude, float $originLongitude, float $destinationLatitude, float $destinationLongitude): float
    {
        $latitudeDifference = deg2rad($destinationLatitude - $originLatitude);
        $longitudeDifference = deg2rad($destinationLongitude - $originLongitude);
        $originLatitudeRadians = deg2rad($originLatitude);
        $destinationLatitudeRadians = deg2rad($destinationLatitude);

        $haversine = sin($latitudeDifference / 2) ** 2
            + cos($originLatitudeRadians) * cos($destinationLatitudeRadians) * sin($longitudeDifference / 2) ** 2;
        $haversine = min(1, max(0, $haversine));

        return 6371.0088 * 2 * asin(sqrt($haversine));
    }
}
