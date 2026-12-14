<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chatbot_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('chatbot_messages', 'response')) {
                $table->text('response')->nullable()->after('message');
            }
            if (!Schema::hasColumn('chatbot_messages', 'conversation_id')) {
                $table->string('conversation_id')->nullable()->after('response');
            }
            if (!Schema::hasColumn('chatbot_messages', 'tokens_used')) {
                $table->integer('tokens_used')->nullable()->after('conversation_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('chatbot_messages', function (Blueprint $table) {
            $table->dropColumn(['response', 'conversation_id', 'tokens_used']);
        });
    }
};