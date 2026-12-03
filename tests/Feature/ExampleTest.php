<?php

test('landing page loads successfully', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('Lost & Found Kampus');
});
