<?php

use App\Models\Kategori;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the book creation page renders its form', function () {
    Kategori::create(['nama' => 'Pemrograman']);

    $response = $this->get(route('buku.create'));

    $response->assertOk()
        ->assertSee('Tambah Buku')
        ->assertSee('Pemrograman');
});
