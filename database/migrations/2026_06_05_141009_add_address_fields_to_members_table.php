<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('address');
            $table->string('address_street')->nullable()->after('birthdate');
            $table->string('address_unit')->nullable()->after('address_street');
            $table->string('address_subdivision')->nullable()->after('address_unit');
            $table->string('address_city')->nullable()->after('address_subdivision');
            $table->string('address_province')->nullable()->after('address_city');
            $table->string('address_zip', 10)->nullable()->after('address_province');
        });
    }

    public function down(): void {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'address_street',
                'address_unit',
                'address_subdivision',
                'address_city',
                'address_province',
                'address_zip',
            ]);
            $table->string('address')->nullable();
        });
    }
};