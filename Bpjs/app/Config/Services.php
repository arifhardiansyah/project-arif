<?php

namespace Config;

use App\Models\UserModel;
use App\Services\AuditLogService;
use App\Services\BillingCycleService;
use App\Services\MidtransService;
use App\Services\PageBannerService;
use App\Services\PetugasOperationalService;
use CodeIgniter\Config\BaseService;
use App\Services\NotificationService;

class Services extends BaseService
{
    public static function petugasOperational(bool $getShared = true): PetugasOperationalService
    {
        if ($getShared) {
            return static::getSharedInstance('petugasOperational');
        }

        return new PetugasOperationalService(
            Database::connect(),
            new UserModel()
        );
    }

    public static function auditLog(bool $getShared = true): AuditLogService
    {
        if ($getShared) {
            return static::getSharedInstance('auditLog');
        }

        return new AuditLogService(Database::connect());
    }

    public static function pageBanner(bool $getShared = true): PageBannerService
    {
        if ($getShared) {
            return static::getSharedInstance('pageBanner');
        }

        return new PageBannerService(Database::connect());
    }

    public static function billingCycle(bool $getShared = true): BillingCycleService
    {
        if ($getShared) {
            return static::getSharedInstance('billingCycle');
        }

        return new BillingCycleService(Database::connect());
    }

    public static function midtrans(bool $getShared = true): MidtransService
    {
        if ($getShared) {
            return static::getSharedInstance('midtrans');
        }

        return new MidtransService(Database::connect());
    }
  
    public static function notification(bool $getShared = true): NotificationService
    {
        if ($getShared) {
            return static::getSharedInstance('notification');
        }

        return new NotificationService(Database::connect());
    }
}