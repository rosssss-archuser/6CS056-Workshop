<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students index page loads', function () {
    Student::factory()->create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
        'phone' => '0771234567',
        'address' => 'Colombo',
        'date_of_birth' => '2000-05-14',
    ]);

    $response = $this->get('/students');

    $response->assertOk();
    $response->assertSee('Alice Johnson');
});

test('a student can be created', function () {
    $response = $this->post('/students', [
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
