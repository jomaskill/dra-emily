<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Diz se uma peça com data marcada (campanha, arte de Natal) está no ar,
 * sempre no fuso da clínica.
 */
class Season
{
    private const TIMEZONE = 'America/Sao_Paulo';

    /**
     * As datas são inclusivas. Sem 'ends' a peça fica desligada; sem 'starts'
     * ela vale desde já.
     *
     * @param  array{starts?: string|null, ends?: string|null}|null  $period
     */
    public static function isRunning(?array $period): bool
    {
        if (blank($period['ends'] ?? null)) {
            return false;
        }

        $today = now(self::TIMEZONE)->startOfDay();

        if (filled($period['starts'] ?? null) && $today->lt(Carbon::parse($period['starts'], self::TIMEZONE))) {
            return false;
        }

        return $today->lte(Carbon::parse($period['ends'], self::TIMEZONE));
    }
}
