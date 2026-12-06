<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            if (! Schema::hasColumn('doctors', 'educations')) {
                $table->json('educations')->nullable()->after('qualification');
            }
            if (! Schema::hasColumn('doctors', 'certifications')) {
                $table->json('certifications')->nullable()->after('educations');
            }
            if (! Schema::hasColumn('doctors', 'work_experiences')) {
                $table->json('work_experiences')->nullable()->after('certifications');
            }
            if (! Schema::hasColumn('doctors', 'languages')) {
                $table->json('languages')->nullable()->after('work_experiences');
            }
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $cols = collect(['educations', 'certifications', 'work_experiences', 'languages'])
                ->filter(fn ($c) => Schema::hasColumn('doctors', $c))
                ->all();

            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
