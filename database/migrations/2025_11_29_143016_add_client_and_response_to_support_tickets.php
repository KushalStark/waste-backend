<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('support_tickets', function (Blueprint $table) {
        $table->unsignedBigInteger('client_id')->nullable()->after('vendor_id');
        $table->text('response')->nullable()->after('status');
    });
}

public function down()
{
    Schema::table('support_tickets', function (Blueprint $table) {
        $table->dropColumn('client_id');
        $table->dropColumn('response');
    });
}

};
