<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 80);
            $table->string('slug', 100)->unique();
            $table->string('tagline', 160)->nullable();
            $table->text('deskripsi');
            $table->json('ciri_khas')->nullable();
            $table->string('warna', 9)->default('#d9b25f');
            $table->decimal('lat', 9, 6)->nullable();
            $table->decimal('lng', 9, 6)->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('hidangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')->constrained('wilayahs')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->string('tagline', 200);
            $table->string('rasa', 20);
            $table->string('jenis', 30);
            $table->string('ikon', 16)->nullable();
            $table->json('ejaan_lain')->nullable();
            $table->text('asal_usul');
            $table->text('filosofi')->nullable();
            $table->json('bahan')->nullable();
            $table->json('alat')->nullable();
            $table->json('cara')->nullable();
            $table->json('variasi')->nullable();
            $table->json('tempat')->nullable();
            $table->text('cara_menikmati')->nullable();
            $table->string('fakta', 300)->nullable();
            $table->json('visual')->nullable();
            $table->json('sumber')->nullable();
            $table->string('gambar_url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('tradisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')->constrained('wilayahs')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('slug', 140)->unique();
            $table->string('kategori', 30);
            $table->string('tagline', 200);
            $table->string('ikon', 16)->nullable();
            $table->text('asal_sejarah')->nullable();
            $table->text('cerita');
            $table->text('makna')->nullable();
            $table->json('unsur')->nullable();
            $table->json('jalannya')->nullable();
            $table->json('jadwal')->nullable();
            $table->json('lokasi')->nullable();
            $table->json('etika')->nullable();
            $table->json('pengakuan')->nullable();
            $table->string('fakta', 300)->nullable();
            $table->json('video')->nullable();
            $table->json('tambahan')->nullable();
            $table->json('sumber')->nullable();
            $table->string('gambar_url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('destinasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')->constrained('wilayahs')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('slug', 140)->unique();
            $table->string('tagline', 200);
            $table->string('ikon', 16)->nullable();
            $table->text('deskripsi');
            $table->text('sejarah')->nullable();
            $table->decimal('lat', 9, 6);
            $table->decimal('lng', 9, 6);
            $table->boolean('koordinat_perkiraan')->default(true);
            $table->json('tips')->nullable();
            $table->json('kaitan')->nullable();
            $table->string('maps_url', 500)->nullable();
            $table->string('gambar_url', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinasis');
        Schema::dropIfExists('tradisis');
        Schema::dropIfExists('hidangans');
        Schema::dropIfExists('wilayahs');
    }
};
