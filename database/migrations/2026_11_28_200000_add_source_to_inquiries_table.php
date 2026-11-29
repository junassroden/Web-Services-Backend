<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Where an inquiry came from: the contact form or the floating chat widget. */
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->enum('source', ['contact_form', 'chat_widget'])->default('contact_form')->after('message')->index();
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
