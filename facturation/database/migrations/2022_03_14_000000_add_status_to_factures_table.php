<?php

use App\Enums\FactureStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->string('etat', 20)->default(FactureStatus::Draft->value)->after('total_ht');
            $table->timestamp('date_paiement')->nullable()->after('etat');
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropColumn(['etat', 'date_paiement']);
        });
    }
};
