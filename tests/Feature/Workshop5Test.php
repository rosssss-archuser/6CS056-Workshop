<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course search is limited to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Course::factory()->for($user)->create(['name' => 'Laravel Basics']);
    Course::factory()->for($otherUser)->create(['name' => 'Laravel Advanced']);

    $this->actingAs($user)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Basics'])
        ->assertJsonMissing(['name' => 'Laravel Advanced']);
});

test('admin can search every course', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $otherUser = User::factory()->create();

    Course::factory()->for($otherUser)->create(['name' => 'Laravel Advanced']);

    $this->actingAs($admin)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonFragment(['name' => 'Laravel Advanced']);
});
