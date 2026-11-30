<?php

namespace Tests\Feature;

use Tests\TestCase;

class GitHubLinksTest extends TestCase
{
    public function test_projects_and_experiences_link_to_github(): void
    {
        $response = $this->get('/');
        $content = $response->getContent();

        $response->assertStatus(200);
        $this->assertSame(3, substr_count($content, 'class="project-link" href="https://github.com/Akrambosku/'));
        $this->assertSame(5, substr_count($content, 'class="experience-github-link project-link mt-3" href="https://github.com/Akrambosku"'));
    }
}
