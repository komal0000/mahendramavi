<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('tuition_amount', 12, 2)->default(0);
            $table->string('tuition_frequency', 20)->default('monthly'); // monthly|term|annual
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['level_id', 'academic_year_id']);
        });

        Schema::create('fee_structure_heads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_structure_id')->constrained('fee_structures')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('frequency', 20)->default('one_time'); // one_time|monthly|term|annual
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('discount_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 40)->default('other');
            $table->string('type', 20)->default('percent'); // percent|fixed
            $table->decimal('value', 12, 2)->default(0);
            $table->string('applies_to', 20)->default('all'); // all|tuition
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('student_discounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('discount_scheme_id')->constrained('discount_schemes')->cascadeOnDelete();
            $table->decimal('custom_value', 12, 2)->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id', 'discount_scheme_id'], 'stu_disc_unique');
        });

        Schema::create('fee_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->unsignedBigInteger('fee_structure_id')->nullable();
            $table->string('title');
            $table->string('period_key', 40);
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->date('due_date');
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('status', 20)->default('unpaid'); // unpaid|partial|paid
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id', 'period_key', 'title'], 'fee_inv_unique');
            $table->index(['student_id', 'due_date']);
        });

        Schema::create('fee_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_invoice_id')->constrained('fee_invoices')->cascadeOnDelete();
            $table->string('head_name');
            $table->string('kind', 20)->default('custom'); // tuition|custom
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('receipt_no')->nullable()->index();
            $table->decimal('amount', 12, 2);
            $table->date('paid_date');
            $table->string('method', 30)->default('cash'); // cash|bank|esewa|khalti|cheque|other
            $table->string('reference_no')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_payment_id')->constrained('fee_payments')->cascadeOnDelete();
            $table->foreignId('fee_invoice_id')->constrained('fee_invoices')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->timestamps();
            $table->unique(['fee_payment_id', 'fee_invoice_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_allocations');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('fee_invoice_items');
        Schema::dropIfExists('fee_invoices');
        Schema::dropIfExists('student_discounts');
        Schema::dropIfExists('discount_schemes');
        Schema::dropIfExists('fee_structure_heads');
        Schema::dropIfExists('fee_structures');
    }
};
