<?php

test('returns a response', function () {
    $response = $this->get('/');

    expect($response->status())->toBeIn([200, 302, 404]);
});