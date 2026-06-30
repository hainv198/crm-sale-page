<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('category')->nullable()->after('code');
        });

        // Pre-fill categories for existing courses based on their codes/names
        foreach (Illuminate\Support\Facades\DB::table('courses')->get() as $course) {
            $category = null;
            $code = strtoupper($course->code ?? '');
            $name = mb_strtolower($course->name ?? '', 'UTF-8');

            if (str_contains($code, 'VLTL') || str_contains($name, 'vật lý trị liệu') || str_contains($name, 'vật lí trị liệu')) {
                $category = 'vltl';
            } elseif (str_contains($code, 'PHCNDQ') || str_contains($name, 'đột quỵ')) {
                $category = 'dotquy';
            } elseif (str_contains($code, 'PHCNNK') || str_contains($name, 'nhi khoa')) {
                $category = 'nhikhoa';
            } elseif (str_contains($code, 'YHCT') || str_contains($code, 'XOABOP') || str_contains($name, 'xoa bóp') || str_contains($name, 'y học cổ truyền')) {
                $category = 'yhct';
            }

            if ($category) {
                Illuminate\Support\Facades\DB::table('courses')->where('id', $course->id)->update(['category' => $category]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
