<?php

use App\Models\Student;
use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});



test('user can delete their account', function () {
    $user = User::factory()->create();
    $recipient = User::factory()->create();
    $student = Student::create([
        'name' => 'Transferred Student',
        'email' => 'transferred@example.com',
        'age' => 20,
        'stage' => 'First',
        'user_id' => $user->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'password',
            'transfer_to_user_id' => $recipient->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertSessionHasNoErrors([], 'userDeletion')
        ->assertRedirect('/');

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);

    $this->assertGuest();
    $this->assertNotNull($recipient->fresh());
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'user_id' => $recipient->id,
    ]);
});



test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
