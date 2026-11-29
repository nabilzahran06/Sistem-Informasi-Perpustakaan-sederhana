
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::table('members', function (Blueprint $table) {
        $table->string('member_code')->nullable()->unique();
        $table->string('name')->nullable();
        $table->string('email')->nullable()->unique();
        $table->string('phone')->nullable();
        $table->text('address')->nullable();
    });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'member_code',
                'name',
                'email',
                'phone',
                'address',
            ]);
        });
    }
};
