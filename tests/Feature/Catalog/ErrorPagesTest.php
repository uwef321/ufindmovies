<?php

namespace Tests\Feature\Catalog;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    #[DataProvider('pages')]
    public function test_errors_have_their_own_page(int $status, string $heading): void
    {
        $this->withoutVite();
        config(['app.debug' => false]);
        Route::get('/broken', fn () => abort($status));

        $this->get('/broken')->assertStatus($status)->assertSee($heading);
    }

    public static function pages(): array
    {
        return [
            [404, 'Nothing is listed at this address'],
            [419, 'This page was open too long'],
            [429, 'Too many requests at once'],
            [500, 'Something broke on our side'],
            [503, 'Closed for maintenance'],
        ];
    }
}
