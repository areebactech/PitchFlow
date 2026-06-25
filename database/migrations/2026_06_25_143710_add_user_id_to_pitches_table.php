<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pitches', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('user_name');
        });

        // Backfill existing pitches user_id by matching user_name
        $pitches = Illuminate\Support\Facades\DB::table('pitches')->get();
        foreach ($pitches as $pitch) {
            $user = Illuminate\Support\Facades\DB::table('users')->where('name', $pitch->user_name)->first();
            if ($user) {
                Illuminate\Support\Facades\DB::table('pitches')->where('id', $pitch->id)->update(['user_id' => $user->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pitches', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
