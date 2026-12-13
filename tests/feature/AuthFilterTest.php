<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * @internal
 */
final class AuthFilterTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testGuestIsRedirectedFromDashboard(): void
    {
        $result = $this->get('/dashboard');

        $result->assertStatus(302);
        $result->assertRedirectTo(rtrim(config('App')->baseURL, '/') . '/login');
    }

    public function testTaskChangesRequireCsrfToken(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('/todo/add', [
            'task'     => 'Should not be saved',
            'priority' => 'High',
        ]);
    }

    public function testStateChangesAreNotAvailableThroughGetRoutes(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('/todo/delete/1');
    }

    public function testTaskUpdatesAreNotAvailableThroughGetRoutes(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('/todo/update/1');
    }
}
