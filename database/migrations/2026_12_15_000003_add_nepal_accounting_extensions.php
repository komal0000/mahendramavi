<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->string('pan_no', 20)->nullable()->after('email');
            $table->string('vat_no', 25)->nullable()->after('pan_no');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('reversal_of_id')->nullable()->after('party_id');
            $table->foreign('reversal_of_id')->references('id')->on('vouchers')->nullOnDelete();
        });

        Schema::create('fiscal_year_locks', function (Blueprint $table) {
            $table->id();
            $table->string('fiscal_year', 20)->unique();
            $table->string('mode', 20);
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('fixed_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('asset_code', 30)->nullable();
            $table->date('purchase_date');
            $table->decimal('cost', 14, 2);
            $table->decimal('salvage_value', 14, 2)->default(0);
            $table->unsignedInteger('life_years')->default(5);
            $table->unsignedBigInteger('account_id')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('accounts')->insertOrIgnore([
            ['code' => '2311', 'name' => 'VAT Payable (Output VAT)', 'type' => 'liability', 'description' => 'VAT charged on sales, payable to IRD by 25th of next month', 'is_system' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '2312', 'name' => 'VAT Input Receivable', 'type' => 'asset', 'description' => 'Input VAT claimable on purchases with valid VAT invoices', 'is_system' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '2321', 'name' => 'TDS Payable', 'type' => 'liability', 'description' => 'Tax deducted at source, to deposit by 25th of next month', 'is_system' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '2902', 'name' => 'Accumulated Fund', 'type' => 'liability', 'description' => 'Surplus transferred at fiscal year closing', 'is_system' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_assets');
        Schema::dropIfExists('fiscal_year_locks');
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropForeign(['reversal_of_id']);
            $table->dropColumn('reversal_of_id');
        });
        Schema::table('parties', function (Blueprint $table) {
            $table->dropColumn(['pan_no', 'vat_no']);
        });
        DB::table('accounts')->whereIn('code', ['2311', '2312', '2321', '2902'])->delete();
    }
};
