<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('record');
        Schema::create('record', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ext_id')->index();
            $table->string('dk', 128)->index();
            $table->string('subject', 255)->default('');
            $table->text('content')->default('');
            $table->unsignedBigInteger('idem_key')->nullable()->unique();
            $table->unsignedSmallInteger('status')->default(0)->index();
            $table->string('provider_msg', 512)->default('');
            $table->unsignedBigInteger('keepcon_msg_id')->default(0);
            $table->unsignedBigInteger('keepcon_seq')->default(0);
            $table->unsignedBigInteger('ct')->index();
            $table->unsignedBigInteger('ut')->index();
        });
    }
}
