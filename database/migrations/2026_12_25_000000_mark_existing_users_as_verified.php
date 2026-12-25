<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MarkExistingUsersAsVerified extends Migration
{
    /**
     * Preserve access for accounts created before email verification was enabled.
     */
    public function up()
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    /**
     * Irreversible data backfill: verified timestamps are not cleared.
     */
    public function down()
    {
    }
}
