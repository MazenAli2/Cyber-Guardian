<?php

namespace Tests\Feature\Livewire;

use App\Livewire\UserDashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(UserDashboard::class)
            ->assertStatus(200);
    }
}
