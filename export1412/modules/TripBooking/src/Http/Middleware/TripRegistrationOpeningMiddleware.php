<?php

namespace Modules\TripBooking\src\Http\Middleware;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class TripRegistrationOpeningMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $registrationConfig = config('trip.');

        if (!is_array($registrationConfig) || !isset($registrationConfig['registration'])) {
            throw new InvalidArgumentException('Trip registration configuration is missing.');
        }

        $opensAtValue = $registrationConfig['registration']['opens_at'] ?? null;
        $timezone = $registrationConfig['registration']['timezone'] ?? null;

        if (!is_string($opensAtValue) || !is_string($timezone)) {
            throw new InvalidArgumentException('Trip registration opening time configuration is invalid.');
        }

        $openingTime = CarbonImmutable::createFromFormat('!Y-m-d H:i:s', $opensAtValue, $timezone);

        if ($openingTime === false || $openingTime->format('Y-m-d H:i:s') !== $opensAtValue) {
            throw new InvalidArgumentException('Trip registration opening time must use Y-m-d H:i:s format.');
        }

        if (CarbonImmutable::now($timezone)->lt($openingTime)) {
            return response()->view('TripBooking::trip.registration_closed', [
                'opensAtLabel' => $openingTime->format('H:i d/m/Y'),
            ], 403);
        }

        return $next($request);
    }
}
