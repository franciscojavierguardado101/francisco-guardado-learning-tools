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
        if (Schema::hasTable('lti_deployments')) {
            return;
        }

        Schema::create('lti_deployments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lti_registration_id')->constrained()->cascadeOnDelete();
            $table->string('deployment_id');
            $table->timestamps();

            $table->unique(['lti_registration_id', 'deployment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lti_deployments');
    }
};
