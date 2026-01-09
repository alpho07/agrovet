<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SupervisorSeeder extends Seeder
{
    public function run(): void
    {
        $so  = User::where('email', 'so@example.com')->first();
        $nsm = User::where('email', 'nsm@example.com')->first();
        $rm  = User::where('email', 'rm@example.com')->first();
        $tm  = User::where('email', 'tm@example.com')->first();
        $pm  = User::where('email', 'pm@example.com')->first();
        $p   = User::where('email', 'p@example.com')->first();

        // Primary supervisor chain (parent_id)
        $nsm->update(['parent_id' => $so->id]);
        $rm->update(['parent_id' => $nsm->id]);
        $tm->update(['parent_id' => $rm->id]);
        $pm->update(['parent_id' => $tm->id]);
        $p->update(['parent_id' => $pm->id]);

        // MULTI-SUPERVISOR (pivot) — enterprise-level
        $so->subordinates()->syncWithoutDetaching([$nsm->id, $rm->id, $pm->id]);
        $nsm->subordinates()->syncWithoutDetaching([$rm->id, $tm->id]);
        $rm->subordinates()->syncWithoutDetaching([$pm->id, $p->id]);
        $tm->subordinates()->syncWithoutDetaching([$p->id]);
    }
}
