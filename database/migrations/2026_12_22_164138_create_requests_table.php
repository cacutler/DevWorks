<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('developer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('project_title');
            $table->text('project_description')->nullable();
            $table->decimal('lower_bound', 7, 2)->nullable();
            $table->decimal('upper_bound', 7, 2)->nullable();
            $table->decimal('pay_rate', 5, 2)->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('requests');
    }
};
