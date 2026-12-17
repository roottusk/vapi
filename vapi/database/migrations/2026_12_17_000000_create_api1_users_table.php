<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * This Project's real Schema lives in a hand-maintained SQL Dump
 * [database/vapi.sql at the Repo Root], imported straight into MySQL by
 * Docker, entirely outside Laravel's Migration System. That means none of
 * its Tables, including a_p_i1_users, can be reproduced by RefreshDatabase
 * in an Automated Test Run. This Migration recreates just the one Table
 * the Tenant-Isolation Test needs, matching the Columns and Types defined
 * in database/vapi.sql, so CI can build a disposable Schema without a
 * MySQL Container. The other 9 API Tables have the same Gap but closing
 * it for all of them is outside the Scope of this Fix...
 */
class CreateApi1UsersTable extends Migration
{
    public function up()
    {
        Schema::create('a_p_i1_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username');
            $table->string('name');
            $table->string('course');
            $table->string('password');
        });
    }

    public function down()
    {
        Schema::dropIfExists('a_p_i1_users');
    }
}
