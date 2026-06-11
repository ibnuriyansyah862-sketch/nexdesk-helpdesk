<?php

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;

it('shows authenticated user tickets on dashboard and filters by status', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::create(['name' => 'General']);

    $openTicket = Ticket::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Open Ticket',
        'description' => 'Open ticket description',
        'priority' => 'medium',
        'status' => 'open',
    ]);

    $closedTicket = Ticket::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Closed Ticket',
        'description' => 'Closed ticket description',
        'priority' => 'low',
        'status' => 'closed',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');
    $response->assertOk()
        ->assertSee('My Request')
        ->assertSee($openTicket->title)
        ->assertSee($closedTicket->title);

    $filteredResponse = $this->actingAs($user)->get('/dashboard?status=open');
    $filteredResponse->assertOk()
        ->assertSee($openTicket->title)
        ->assertDontSee($closedTicket->title);
});
