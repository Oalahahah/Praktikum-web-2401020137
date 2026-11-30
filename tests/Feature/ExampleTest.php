<?php

test('the application redirects to the mahasiswa page', function () {
    $response = $this->get('/');

    $response->assertRedirect('/mahasiswa');
});
