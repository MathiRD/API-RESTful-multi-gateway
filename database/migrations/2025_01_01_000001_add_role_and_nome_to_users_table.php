<?php

use App\Enums\RegraUsuarioEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'nome')) {
                $table->string('nome')->after('id')->nullable();
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default(RegraUsuarioEnum::USER->value)->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'nome')) {
                $table->dropColumn('nome');
            }
        });
    }
};