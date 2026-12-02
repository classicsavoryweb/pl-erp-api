<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bdo_branches', function (Blueprint $table) {
            $table->id();
            $table->string("branch_name");
            $table->string("branch_address");
            $table->string("address_name");
            $table->string("position")->nullable();
            $table->string("contact")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bdo_branches');
    }
};
