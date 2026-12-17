<?php

use App\CustomClasses\DatabaseMigration;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


class CreateFlagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
        public function up()
    {
        Schema::create('flags', function (Blueprint $table) {
            $table->increments('challengeid');
            $table->string('flag');
        });

        // Fix: DatabaseMigration::flags() returns a flat Associative Array
        // keyed "1".."10", which Laravel's Query Builder reads as Column
        // Names for a single Row rather than 10 separate Rows. Reshape it
        // into proper [challengeid, flag] Rows before inserting...
        $rows = [];
        foreach (DatabaseMigration::flags() as $challengeId => $flag)
        {
            $rows[] = ['challengeid' => (int) $challengeId, 'flag' => $flag];
        }

        DB::table('flags')->insert($rows);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('flags');
    }
}
