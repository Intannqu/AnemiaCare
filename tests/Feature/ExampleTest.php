<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $reponse = $this->get('/');

    $reponse->assertStatus(200);
});