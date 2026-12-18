<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mcp_tokens')) {
            Schema::create('mcp_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('token_hash', 64)->unique();
                $table->string('token_prefix', 16);
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->json('abilities')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->string('last_used_ip', 45)->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('mcp_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('mcp_tokens', 'abilities')) {
                $table->json('abilities')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('mcp_tokens', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('abilities');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('mcp_tokens')) {
            Schema::table('mcp_tokens', function (Blueprint $table) {
                if (Schema::hasColumn('mcp_tokens', 'abilities')) {
                    $table->dropColumn('abilities');
                }
                if (Schema::hasColumn('mcp_tokens', 'is_active')) {
                    $table->dropColumn('is_active');
                }
            });
        }
    }
};
