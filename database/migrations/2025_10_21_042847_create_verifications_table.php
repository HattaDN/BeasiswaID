<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('verifications', function (Blueprint $table) {
            $table->id('verification_id');
            $table->foreignId('registration_id')->constrained('registrations', 'registration_id');
            $table->foreignId('verified_by')->constrained('users', 'user_id');
            $table->text('note')->nullable();
            $table->enum('verification_status', ['valid', 'invalid']);
            $table->timestamp('verified_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('verifications');
    }
};
