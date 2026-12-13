<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('qr_token', 32)->nullable()->unique()->after('id');
        });

        // Give members you already have a token too
        DB::table('members')->whereNull('qr_token')->lazyById()->each(function ($member) {
            DB::table('members')
                ->where('id', $member->id)
                ->update(['qr_token' => Str::random(32)]);
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn('qr_token');
        });
    }
};
