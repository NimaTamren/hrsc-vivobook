<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('permits', function (Blueprint $table) {
            // Kolom ini untuk mengelompokkan 10 orang dalam 1 Surat Jalan
            $table->string('letter_reference')->after('id')->nullable()->index();
        });
    }

    public function down()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->dropColumn('letter_reference');
        });
    }
};
