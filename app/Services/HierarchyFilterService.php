<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class HierarchyFilterService
{
    public function filterForUser(Builder $query, string $column = 'user_id'): Builder
    {
        $user = auth()->user()->loadMissing([
            'roles',
            'subordinates',
            'counties',
            'subCounties'
        ]);

        //-------------------------------------------
        // 1. SUPER ADMIN BYPASS
        //-------------------------------------------
        if ($user->hasRole('super_admin')) {
            \Log::info("BYPASS: super_admin");
            return $query;
        }

        //-------------------------------------------
        // 2. FULL ACCESS ROLES
        //-------------------------------------------
        if ($user->hasAnyRole([
            'Shop Owner (SO)',
            'Super Admin (SA)',
            'National Sales Manager (NSM)',
        ])) {
            \Log::info("BYPASS: high-level role");
            return $query;
        }

        //-------------------------------------------
        // 3. HIERARCHICAL FILTERING
        //-------------------------------------------
        $subordinateIds = $user->subordinateIdsFlattened();
        $subordinateIds[] = $user->id;
        $subordinateIds = array_unique($subordinateIds);

        //-------------------------------------------
        // 4. COUNTY / SUBCOUNTY FILTERS (OPTIONAL)
        //-------------------------------------------
        $countyIds = $user->counties->pluck('id')->toArray();
        $subCountyIds = $user->subCounties->pluck('id')->toArray();

        \Log::info("ROLE:", $user->roles->pluck('name'));
        \Log::info("SUBIDS:", $subordinateIds);
        \Log::info("COUNTIES:", $countyIds);
        \Log::info("SUBCOUNTIES:", $subCountyIds);

        //-------------------------------------------
        // USERS ONLY FILTERED BY ID IF NO LOCATIONS SET
        //-------------------------------------------
        $query->whereIn($column, $subordinateIds);

        //-------------------------------------------
        // If counties assigned, enforce county match
        //-------------------------------------------
        if (!empty($countyIds)) {
            $query->whereIn('county_id', $countyIds);
        }

        //-------------------------------------------
        // If subcounties assigned, enforce subcounty match
        //-------------------------------------------
        if (!empty($subCountyIds)) {
            $query->whereIn('sub_county_id', $subCountyIds);
        }

        return $query;
    }
}
