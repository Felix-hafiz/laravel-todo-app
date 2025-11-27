<?php

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test('GET todo', function () {
    $response = $this->get('/todo');

    $response->assertStatus(200);

    $response->assertSeeText('Todo');
});

test('POST todo', function () {
    $response = $this->post('/todo', [
        'todo' => 'test message',
    ]);

    $response->assertStatus(302);

    $response->assertRedirect('/todo');
});

test('DELETE todo', function () {
    $todo = Todo::factory()->create([
        'message' => 'Test todo',
        'completed' => false
    ]);

    $response = $this->delete("/todo/{$todo->id}");

    $response->assertStatus(302);
    $response->assertRedirect('/todo');

    $this->assertDatabaseMissing('todos', [
        'id' => $todo->id
    ]);
});

test('PUT todo', function () {
    $todo = Todo::factory()->create([
        'message' => 'Test todo',
        'completed' => false
    ]);

    $response = $this->put("/todo/{$todo->id}", [
        'todo' => 'Test todo',
        'completed' => true
    ]);

    $response->assertStatus(302);
    $response->assertRedirect('/todo');

    $this->assertDatabaseHas('todos', [
        'id' => $todo->id,
        'completed' => true
    ]);
});

test('check root to redirect to /todo', function () {

    $response = $this->get('/');

    $response->assertStatus(302);

    $response->assertRedirect('/todo');
});
