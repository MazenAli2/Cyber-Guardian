<?php

namespace Tests\Feature\Livewire;

use App\Livewire\LandingPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(LandingPage::class)
            ->assertStatus(200);
    }
}
