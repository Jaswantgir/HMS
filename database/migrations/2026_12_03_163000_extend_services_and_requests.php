<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hospital_services', function (Blueprint $table) {
            if (! Schema::hasColumn('hospital_services', 'details')) {
                $table->json('details')->nullable()->after('description');
            }
            if (! Schema::hasColumn('hospital_services', 'page_type')) {
                $table->string('page_type')->default('generic')->after('details');
            }
        });

        if (! Schema::hasTable('service_requests')) {
            Schema::create('service_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('hospital_service_id')->nullable()->constrained('hospital_services')->nullOnDelete();
                $table->string('request_type')->default('inquiry'); // inquiry | lab_test | bed_inquiry
                $table->string('patient_name');
                $table->string('phone');
                $table->string('email')->nullable();
                $table->unsignedTinyInteger('age')->nullable();
                $table->string('gender')->nullable();
                $table->string('preferred_date')->nullable();
                $table->string('preferred_time')->nullable();
                $table->string('test_name')->nullable();
                $table->string('ward_preference')->nullable();
                $table->text('message')->nullable();
                $table->string('status')->default('new');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');

        Schema::table('hospital_services', function (Blueprint $table) {
            $cols = collect(['details', 'page_type'])
                ->filter(fn ($c) => Schema::hasColumn('hospital_services', $c))
                ->all();
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
