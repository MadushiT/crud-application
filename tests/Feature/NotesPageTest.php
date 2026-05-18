<?php

use App\Models\User;

it('allows an authenticated user to visit the notes page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('notes'));

    $response->assertStatus(200);
    $response->assertSeeText('Notes');
    $response->assertSeeText('Create Note');
});
