<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('type', 20); // asset|liability|income|expense
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('description')->nullable();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->string('opening_type', 10)->default('debit'); // debit|credit
            $table->boolean('is_system')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->index(['type', 'active']);
        });

        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 30)->default('other'); // customer|vendor|student|guardian|staff|other
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->string('opening_type', 10)->default('debit');
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('accounting_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('fiscal_year', 20)->unique();
            $table->unsignedBigInteger('last_number')->default(0);
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no')->unique();
            $table->string('fiscal_year', 20)->index();
            $table->date('voucher_date')->index();
            $table->string('type', 20)->default('general'); // general|payment|receipt|contra|sales|purchase
            $table->foreignId('party_id')->nullable()->constrained('parties')->nullOnDelete();
            $table->string('narration')->nullable();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('voucher_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('vouchers')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->restrictOnDelete();
            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);
            $table->string('narration')->nullable();
            $table->timestamps();
            $table->index(['account_id', 'voucher_id']);
        });

        Schema::create('accounting_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 60)->default('other');
            $table->string('original_name');
            $table->string('stored_path');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->json('zip_entries')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('category');
        });

        // Default chart of accounts (Nepal school defaults). Codes: 1xxx
        // Assets, 2xxx Liabilities, 4xxx Income, 5xxx Expenses.
        $now = now();
        $defaults = [
            // Assets
            ['1001', 'Cash in Hand', 'asset', 'Cash at office/school safe'],
            ['1002', 'Bank Account', 'asset', 'School bank accounts'],
            ['1101', 'Accounts Receivable', 'asset', 'Amounts receivable from parties'],
            ['1102', 'Student Fees Receivable', 'asset', 'Unpaid student fees'],
            ['1201', 'Fixed Assets', 'asset', 'Land, building, furniture, equipment'],
            ['1301', 'Prepaid Expenses', 'asset', 'Rent/insurance paid in advance'],
            // Liabilities
            ['2101', 'Accounts Payable', 'liability', 'Amounts payable to vendors/parties'],
            ['2201', 'Salary Payable', 'liability', 'Unpaid staff salaries'],
            ['2301', 'Taxes Payable (VAT/TDS)', 'liability', 'VAT and TDS payable to authorities'],
            ['2401', 'Loans Payable', 'liability', 'Bank/institutional loans'],
            ['2901', 'Other Current Liabilities', 'liability', 'Miscellaneous payables'],
            // Income
            ['4101', 'Tuition Fee Income', 'income', ''],
            ['4102', 'Admission Fee Income', 'income', ''],
            ['4103', 'Transport Income', 'income', ''],
            ['4201', 'Other Income', 'income', 'Exam, misc and other charges'],
            ['4301', 'Donations & Grants', 'income', 'Donations and grants received'],
            // Expenses
            ['5101', 'Salary Expense', 'expense', 'Teaching and non-teaching staff salaries'],
            ['5201', 'Rent Expense', 'expense', ''],
            ['5301', 'Utilities Expense', 'expense', 'Electricity, water, internet, phone'],
            ['5401', 'Stationery & Supplies', 'expense', ''],
            ['5501', 'Transport Expense', 'expense', 'Vehicle fuel and maintenance'],
            ['5601', 'Maintenance & Repairs', 'expense', ''],
            ['5701', 'Bank Charges', 'expense', ''],
            ['5901', 'Miscellaneous Expense', 'expense', ''],
        ];
        foreach ($defaults as [$code, $name, $type, $description]) {
            DB::table('accounts')->insertOrIgnore([
                'code' => $code, 'name' => $name, 'type' => $type,
                'description' => $description ?: null, 'is_system' => true, 'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accounting_documents');
        Schema::dropIfExists('voucher_lines');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('accounting_sequences');
        Schema::dropIfExists('parties');
        Schema::dropIfExists('accounts');
    }
};
