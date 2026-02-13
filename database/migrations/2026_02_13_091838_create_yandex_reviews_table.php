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
        Schema::create('yandex_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yandex_organization_id')->references('id')->on('yandex_organizations')->cascadeOnDelete();

            $table->text('person_name');
            $table->text('person_phone')->nullable();
            $table->string('external_id');

            $table->date('date');
            $table->float('estimation');
            $table->text('text');

            $table->timestamps();

            $table->unique(['yandex_organization_id', 'external_id'], 'yandex_reviews_org_ext_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yandex_reviews');
    }
};
