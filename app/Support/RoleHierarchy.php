<?php

namespace App\Support;

class RoleHierarchy
{
    public const SO = 'Shop Owner (SO)';
    public const SA = 'Super Admin (SA)';
    public const NSM = 'National Sales Manager (NSM)';
    public const RM = 'Regional Manager (RM)';
    public const TM = 'Technical Manager (TM)';
    public const PM = 'Production Manager (PM)';
    public const P  = 'Promoter (P)';

    /** Role assignment capabilities */
    public static function assignableBy($role): array
    {
        return match ($role) {
            self::SO, self::SA => [
                self::NSM,
                self::RM,
                self::TM,
                self::PM,
                self::P
            ],
            self::NSM => [
                self::RM,
                self::TM,
                self::P
            ],
            self::RM => [
                self::TM,
                self::P
            ],
            self::TM => [
                self::P
            ],
            default => []
        };
    }

    public static function inheritance(): array
    {
        return [
            self::SO => [self::SA, self::NSM, self::RM, self::TM, self::P, self::PM],
            self::SA => [self::NSM, self::RM, self::TM, self::P, self::PM],
            self::NSM => [self::RM, self::TM, self::P, self::PM],
            self::RM => [self::TM, self::P, self::PM],
            self::TM => [self::P, self::PM],
            self::P  => [self::PM],
            self::PM => [],
        ];
    }
}
