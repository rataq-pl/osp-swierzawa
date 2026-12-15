<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Zgłoszenia osób chętnych do wstąpienia do OSP Świerzawa (formularz pod wpisem o naborze). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zgloszenia_naboru', function (Blueprint $table) {
            $table->id();
            $table->string('imie', 60);
            $table->string('nazwisko', 80);
            $table->date('data_urodzenia');
            $table->string('telefon', 30);
            $table->string('email', 150)->nullable();
            $table->string('miejscowosc', 100);
            $table->string('czlonkostwo', 20);      // nie | osp_swierzawa | inna_osp | mdp
            $table->string('zainteresowanie', 20);  // ratownik | mdp | wspierajacy
            $table->boolean('prawo_jazdy_c')->default(false);
            $table->text('doswiadczenie')->nullable();
            $table->string('status', 20)->default('nowe'); // nowe | kontakt | przyjete | rezygnacja
            $table->text('notatka')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zgloszenia_naboru');
    }
};
