<?php

declare(strict_types=1);

/**
 * Location payload for check-in (standard + QR) and check-out.
 *
 * Request fields (all optional unless LOCATION_PAYLOAD_REQUIRED is true):
 *   method               'MANUAL' (standard) or 'QR'. Check-in only. Must match the endpoint.
 *   location_status      'captured' | 'denied' | 'unavailable' | 'timeout'
 *   latitude             -90..90, required when location_status is 'captured'
 *   longitude            -180..180, required when location_status is 'captured'
 *   location_accuracy_m  >= 0, optional
 *
 * Needs error-handler.php (sendJsonError) to be loaded by the endpoint first.
 */

const LOCATION_STATUSES = ['captured', 'denied', 'unavailable', 'timeout'];
const LOCATION_METHODS = ['MANUAL', 'QR'];

// Set to true once every UI sends location: requests without it then get 422.
const LOCATION_PAYLOAD_REQUIRED = false;

/** Returns a float for a real number or numeric string, otherwise null. */
function locationNumber(mixed $value): ?float
{
    if (is_int($value) || is_float($value)) {
        return is_finite((float) $value) ? (float) $value : null;
    }

    if (is_string($value) && is_numeric($value)) {
        return (float) $value;
    }

    return null;
}

/**
 * Validates the location fields from a decoded JSON body.
 * Sends a 422 JSON error and stops when something is wrong.
 *
 * @param mixed $input decoded JSON body (anything that is not an array is treated as empty)
 * @param string|null $expectedMethod 'MANUAL' or 'QR' for check-in endpoints, null for check-out
 * @return array{latitude: ?float, longitude: ?float, location_accuracy_m: ?float, location_status: ?string}
 */
function parseLocationPayload(mixed $input, ?string $expectedMethod = null): array
{
    $input = is_array($input) ? $input : [];

    if ($expectedMethod !== null && array_key_exists('method', $input)) {
        $method = $input['method'];

        if (!is_string($method) || !in_array($method, LOCATION_METHODS, true) || $method !== $expectedMethod) {
            sendJsonError(422, 'Unknown or mismatched sign-in method.', 'INVALID_METHOD');
        }
    }

    $empty = [
        'latitude' => null,
        'longitude' => null,
        'location_accuracy_m' => null,
        'location_status' => null,
    ];

    if (!array_key_exists('location_status', $input)) {
        if (LOCATION_PAYLOAD_REQUIRED) {
            sendJsonError(422, 'Location is required.', 'LOCATION_REQUIRED');
        }

        return $empty;
    }

    $status = $input['location_status'];

    if (!is_string($status) || !in_array($status, LOCATION_STATUSES, true)) {
        sendJsonError(422, 'Unknown location status.', 'INVALID_LOCATION_STATUS');
    }

    // Denied / unavailable / timeout: any coordinates sent are dropped.
    if ($status !== 'captured') {
        return ['location_status' => $status] + $empty;
    }

    $latitude = locationNumber($input['latitude'] ?? null);
    $longitude = locationNumber($input['longitude'] ?? null);

    if (
        $latitude === null || $longitude === null
        || $latitude < -90 || $latitude > 90
        || $longitude < -180 || $longitude > 180
    ) {
        sendJsonError(422, 'Latitude or longitude is missing or out of range.', 'INVALID_COORDINATES');
    }

    $accuracy = null;

    if (array_key_exists('location_accuracy_m', $input) && $input['location_accuracy_m'] !== null) {
        $accuracy = locationNumber($input['location_accuracy_m']);

        if ($accuracy === null || $accuracy < 0 || $accuracy > 999999.99) {
            sendJsonError(422, 'Location accuracy is invalid.', 'INVALID_COORDINATES');
        }
    }

    return [
        'latitude' => round($latitude, 8),
        'longitude' => round($longitude, 8),
        'location_accuracy_m' => $accuracy === null ? null : round($accuracy, 2),
        'location_status' => 'captured',
    ];
}

/**
 * Saves the location on an attendance row that was just created or closed.
 * A failure here is logged and never turns a successful clock action into an error.
 *
 * @param array{latitude: ?float, longitude: ?float, location_accuracy_m: ?float, location_status: ?string} $location
 * @param 'in'|'out' $when 'in' also tags the row's `method` ('MANUAL' or 'QR')
 */
function saveAttendanceLocation(PDO $pdo, int $recordId, array $location, string $when, ?string $method = null): void
{
    if ($recordId <= 0) {
        return;
    }

    try {
        if ($when === 'out') {
            if ($location['location_status'] === null) {
                return;
            }

            $stmt = $pdo->prepare(
                'UPDATE attendance
                 SET clock_out_latitude = :latitude,
                     clock_out_longitude = :longitude,
                     clock_out_location_accuracy_m = :accuracy,
                     clock_out_location_status = :status
                 WHERE record_id = :record_id'
            );
            $stmt->execute([
                ':latitude' => $location['latitude'],
                ':longitude' => $location['longitude'],
                ':accuracy' => $location['location_accuracy_m'],
                ':status' => $location['location_status'],
                ':record_id' => $recordId,
            ]);

            return;
        }

        $stmt = $pdo->prepare(
            'UPDATE attendance
             SET method = COALESCE(:method, method),
                 latitude = :latitude,
                 longitude = :longitude,
                 location_accuracy_m = :accuracy,
                 location_status = :status
             WHERE record_id = :record_id'
        );
        $stmt->execute([
            ':method' => $method,
            ':latitude' => $location['latitude'],
            ':longitude' => $location['longitude'],
            ':accuracy' => $location['location_accuracy_m'],
            ':status' => $location['location_status'],
            ':record_id' => $recordId,
        ]);
    } catch (PDOException $e) {
        error_log('Could not save attendance location for record ' . $recordId);
    }
}