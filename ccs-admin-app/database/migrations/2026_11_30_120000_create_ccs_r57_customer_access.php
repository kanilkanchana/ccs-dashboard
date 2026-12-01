<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('ccs_r57_access_challenges',function(Blueprint $t){
   $t->string('id',64)->primary();$t->unsignedBigInteger('customer_id')->unique();
   $t->string('plate',80);$t->string('phone_hash',64);$t->string('email_hash',64)->nullable();
   $t->string('channel',20);$t->string('purpose',12);$t->string('secret_hash',64)->unique();
   $t->boolean('consent')->default(false);$t->string('session_hash',64)->nullable();$t->string('revision',80);$t->string('epoch',120);
   $t->unsignedBigInteger('account_id')->nullable();$t->unsignedBigInteger('account_version')->default(0);
   $t->unsignedBigInteger('expires');$t->unsignedTinyInteger('attempts')->default(0);$t->unsignedBigInteger('consumed')->nullable();$t->timestamps();
  });
  Schema::create('ccs_r57_message_events',function(Blueprint $t){
   $t->bigIncrements('id');$t->string('event_key',64)->unique();$t->string('kind',60);$t->unsignedBigInteger('subject_id');
   $t->string('contact_hash',64);$t->text('payload');$t->string('wa_state',40)->default('pending');$t->string('email_state',40)->default('pending');
   $t->string('wa_id',250)->nullable();$t->string('email_id',250)->nullable();$t->timestamps();$t->index(['wa_state','id']);$t->index(['email_state','id']);
  });
 }
 public function down(): void {Schema::dropIfExists('ccs_r57_message_events');Schema::dropIfExists('ccs_r57_access_challenges');}
};
