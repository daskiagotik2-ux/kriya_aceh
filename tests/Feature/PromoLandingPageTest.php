<?php

it('renders the category campaigns and navigation on the landing page', function () {
    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Promo per Kategori')
        ->assertSee('Pesona Songket Aceh')
        ->assertDontSee('Gaya Kerawang Gayo')
        ->assertDontSee('Anyaman Tanah Rencong')
        ->assertDontSee('Oleh-Oleh Serambi Mekkah')
        ->assertDontSee('Warisan Emas Aceh')
        ->assertSee('Songket')
        ->assertDontSee('Perhiasan');
});
