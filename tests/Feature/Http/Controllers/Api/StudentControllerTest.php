<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists students as JSON', function () {
    $student = Student::factory()->create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
    ]);

    $response = $this->getJson('/api/students');

    $response->assertOk()
        ->assertJsonPath('data.0.id', $student->id)
        ->assertJsonPath('data.0.name', 'Alice Johnson')
        ->assertJsonPath('data.0.email', 'alice@example.com');
});

it('creates a student and returns the created record', function () {
    $studentData = [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '0777654321',
        'address' => 'Kandy',
        'date_of_birth' => '1999-11-20',
    ];

    $response = $this->postJson('/api/students', $studentData);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Bob Smith')
        ->assertJsonPath('data.email', 'bob@example.com');

    $this->assertDatabaseHas('students', $studentData);
});

it('returns one student as JSON', function () {
    $student = Student::factory()->create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
    ]);

    $response = $this->getJson('/api/students/'.$student->id);

    $response->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Alice Johnson');
});

it('updates a student and keeps its existing email valid', function () {
    $student = Student::factory()->create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
    ]);
    $updatedData = [
        'name' => 'Alice Smith',
        'email' => 'alice@example.com',
        'phone' => '0777654321',
        'address' => 'Colombo',
        'date_of_birth' => '2000-05-14',
    ];

    $response = $this->putJson('/api/students/'.$student->id, $updatedData);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Alice Smith');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        ...$updatedData,
    ]);
});

it('deletes a student and returns no content', function () {
    $student = Student::factory()->create();

    $response = $this->deleteJson('/api/students/'.$student->id);

    $response->assertNoContent();
    $this->assertModelMissing($student);
});

it('returns validation errors when required student data is missing', function () {
    $response = $this->postJson('/api/students', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone', 'address', 'date_of_birth']);

    $this->assertDatabaseCount('students', 0);
});

it('rejects a duplicate student email', function () {
    Student::factory()->create(['email' => 'alice@example.com']);

    $response = $this->postJson('/api/students', [
        'name' => 'Another Alice',
        'email' => 'alice@example.com',
        'phone' => '0777654321',
        'address' => 'Kandy',
        'date_of_birth' => '1999-11-20',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('email');

    $this->assertDatabaseCount('students', 1);
});
