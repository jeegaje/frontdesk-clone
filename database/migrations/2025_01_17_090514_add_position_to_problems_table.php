<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->integer('position')->unsigned()->after('category_id');
        });

        $categories = DB::table('problems')
            ->select('category_id')
            ->distinct()
            ->get();

        foreach ($categories as $category) {
            $items = DB::table('problems')
                ->where('category_id', $category->category_id)
                ->orderBy('created_at')
                ->get();

            $position = 1;
            foreach ($items as $item) {
                DB::table('problems')
                    ->where('id', $item->id)
                    ->update(['position' => $position]);;
                $position++;
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};
