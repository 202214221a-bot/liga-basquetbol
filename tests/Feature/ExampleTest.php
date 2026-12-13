<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_un_visitante_es_redirigido_al_inicio(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('inicio'));
    }
}