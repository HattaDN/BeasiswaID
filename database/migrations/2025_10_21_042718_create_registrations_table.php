<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id('registration_id');
            $table->foreignId('user_id')->constrained('users', 'user_id');
            $table->foreignId('scholarship_id')->constrained('scholarships', 'scholarship_id');
            $table->timestamp('applied_at');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('document')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrations');
    }
};
