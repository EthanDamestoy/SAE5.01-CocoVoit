<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use App\Services\CarteService;
use App\Services\PaiementService;
use App\Services\ProfilService;
use App\Services\ReservationService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    public static function profilService(bool $getShared = true): ProfilService
    {
        if ($getShared) {
            return static::getSharedInstance('profilService');
        }

        return new ProfilService();
    }

    public static function paiementService(bool $getShared = true): PaiementService
    {
        if ($getShared) {
            return static::getSharedInstance('paiementService');
        }

        return new PaiementService(config(Stripe::class));
    }

    public static function carteService(bool $getShared = true): CarteService
    {
        if ($getShared) {
            return static::getSharedInstance('carteService');
        }

        return new CarteService(static::paiementService());
    }

    public static function reservationService(bool $getShared = true): ReservationService
    {
        if ($getShared) {
            return static::getSharedInstance('reservationService');
        }

        return new ReservationService(static::paiementService());
    }
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */
}
