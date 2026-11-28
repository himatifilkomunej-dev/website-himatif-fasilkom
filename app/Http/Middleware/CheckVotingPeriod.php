<?php

namespace App\Http\Middleware;

use App\Services\PemiluSettingService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVotingPeriod
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = app(PemiluSettingService::class)->getSettings();
        $currentDate = now();
        $campaignStart = $settings['campaign'];
        $votingStart = $settings['start'];
        $votingEnd = $settings['end'];
        if ($currentDate < $votingStart) {
            if ($currentDate > $campaignStart) {
                if (strcmp($request->path(), 'pemilu') === 0) {
                    return $next($request);
                } 
                return redirect('/pemilu/info?status=campaign');
            } 
            return redirect('/pemilu/info?status=notstarted');
        } else  if ($currentDate > $votingEnd) {
            return redirect('/pemilu/info?status=ended'); 
        }

        return $next($request);

    }
}
