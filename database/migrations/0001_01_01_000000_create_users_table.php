<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->string('company')->default('');
            $table->string('dept_name')->default('');
            $table->string('job_title')->default('');
            $table->string('territory')->default('');
            $table->string('sal_code')->default('');
            $table->string('name_short')->default('');

            $table->boolean('is_admin')->default(false);
            $table->boolean('is_active')->default(false);
            $table->boolean('is_deleted')->default(false);
            $table->boolean('module_oips')->default(false);
            $table->boolean('module_mkt')->default(false);
            $table->boolean('module_sal')->default(false);
            $table->boolean('module_tek')->default(false);
            $table->boolean('module_wms')->default(false);
            $table->boolean('module_scm')->default(false);
            $table->boolean('module_a')->default(false);
            $table->boolean('module_b')->default(false);
            $table->boolean('module_c')->default(false);
            $table->boolean('module_d')->default(false);
            $table->boolean('module_e')->default(false);
            $table->boolean('module_f')->default(false);


            $table->rememberToken();
            $table->timestamps();
            $table->boolean('bool_01')->default(false);
            $table->boolean('bool_02')->default(false);
            $table->boolean('bool_03')->default(false);
            $table->boolean('bool_04')->default(false);
            $table->boolean('bool_05')->default(false);
            $table->boolean('bool_06')->default(false);
            $table->boolean('bool_07')->default(false);
            $table->boolean('bool_08')->default(false);
            $table->boolean('bool_09')->default(false);
            $table->boolean('bool_10')->default(false);
            $table->boolean('bool_11')->default(false);
            $table->boolean('bool_12')->default(false);
            $table->boolean('bool_13')->default(false);
            $table->boolean('bool_14')->default(false);
            $table->boolean('bool_15')->default(false);
            $table->boolean('bool_16')->default(false);
            $table->boolean('bool_17')->default(false);
            $table->boolean('bool_18')->default(false);
            $table->boolean('bool_19')->default(false);
            $table->boolean('bool_20')->default(false);
            $table->text('v_char01')->default('');
            $table->text('v_char02')->default('');
            $table->text('v_char03')->default('');
            $table->text('v_char04')->default('');
            $table->text('v_char05')->default('');
            $table->text('v_char06')->default('');
            $table->text('v_char07')->default('');
            $table->text('v_char08')->default('');
            $table->text('v_char09')->default('');
            $table->text('v_char10')->default('');
            $table->text('v_char11')->default('');
            $table->text('v_char12')->default('');
            $table->text('v_char13')->default('');
            $table->text('v_char14')->default('');
            $table->text('v_char15')->default('');
            $table->text('v_char16')->default('');
            $table->text('v_char17')->default('');
            $table->text('v_char18')->default('');
            $table->text('v_char19')->default('');
            $table->text('v_char20')->default('');
            $table->integer('v_int01')->default(0);
            $table->integer('v_int02')->default(0);
            $table->integer('v_int03')->default(0);
            $table->integer('v_int04')->default(0);
            $table->integer('v_int05')->default(0);
            $table->integer('v_int06')->default(0);
            $table->integer('v_int07')->default(0);
            $table->integer('v_int08')->default(0);
            $table->integer('v_int09')->default(0);
            $table->integer('v_int10')->default(0);
            $table->integer('v_int11')->default(0);
            $table->integer('v_int12')->default(0);
            $table->integer('v_int13')->default(0);
            $table->integer('v_int14')->default(0);
            $table->integer('v_int15')->default(0);
            $table->integer('v_int16')->default(0);
            $table->integer('v_int17')->default(0);
            $table->integer('v_int18')->default(0);
            $table->integer('v_int19')->default(0);
            $table->integer('v_int20')->default(0);
            $table->date('v_date01')->nullable();
            $table->date('v_date02')->nullable();
            $table->date('v_date03')->nullable();
            $table->date('v_date04')->nullable();
            $table->date('v_date05')->nullable();
            $table->date('v_date06')->nullable();
            $table->date('v_date07')->nullable();
            $table->date('v_date08')->nullable();
            $table->date('v_date09')->nullable();
            $table->date('v_date10')->nullable();
            $table->date('v_date11')->nullable();
            $table->date('v_date12')->nullable();
            $table->date('v_date13')->nullable();
            $table->date('v_date14')->nullable();
            $table->date('v_date15')->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
