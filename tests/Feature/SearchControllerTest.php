<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_keyword_redirects_back_with_error_message(): void
    {
        $this->from(route('beranda'))
            ->get('/search?k=')
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('error', 'Masukkan kata kunci pencarian terlebih dahulu.');
    }
}
