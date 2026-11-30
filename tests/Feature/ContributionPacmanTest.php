<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContributionPacmanTest extends TestCase
{
    public function test_contribution_graph_has_collectible_cells_for_pacman(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $this->assertStringContainsString('<animateMotion dur="22s" repeatCount="indefinite" rotate="auto">', $response->getContent());
        $this->assertSame(7, substr_count($response->getContent(), 'class="pacman-food '));
    }
}
