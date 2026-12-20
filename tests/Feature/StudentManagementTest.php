<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students index page loads', function () {
    $user = User::factory()->create();
    Student::factory()->create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
        'phone' => '0771234567',
        'address' => 'Colombo',
        'date_of_birth' => '2000-05-14',
    ]);

    $response = $this->actingAs($user)->get('/students');

    $response->assertOk();
    $response->assertSee('student-table-body');
    $response->assertDontSee('Alice Johnson');
});

test('students data endpoint searches and paginates', function () {
    $user = User::factory()->create();
    Student::factory()->count(12)->sequence(
        ['name' => 'John Smith'],
        ['name' => 'Jane Doe'],
    )->create();

    $response = $this->actingAs($user)
        ->getJson('/students/data?search=John&page=1');

    $response->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('total', 6)
        ->assertJsonCount(5, 'students');

    $this->actingAs($user)
        ->getJson('/students/data?search=John&page=2')
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonCount(1, 'students');
});

test('a student can be created', function () {
    $user = User::factory()->create();
    $response = $this->actingAs($user)->post('/students', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '0777654321',
        'address' => 'Kandy',
        'date_of_birth' => '1999-11-20',
    ]);

    $response->assertRedirect('/students');
    $this->assertDatabaseHas('students', [
        'email' => 'bob@example.com',
        'name' => 'Bob Smith',
    ]);
});
