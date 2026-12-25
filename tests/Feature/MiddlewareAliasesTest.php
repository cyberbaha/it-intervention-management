<?php

namespace Tests\Feature;

use Illuminate\Contracts\Http\Kernel as HttpKernel;
use ReflectionClass;
use Tests\TestCase;

/**
 * Les alias de middleware déclarés dans App\Http\Kernel doivent pointer vers
 * une classe existante : une classe inexistante fait échouer la résolution
 * du middleware au runtime (erreur 500 sur /login, page de connexion
 * inatteignable).
 */
class MiddlewareAliasesTest extends TestCase
{
    private function aliasDeMiddleware(): array
    {
        $kernel = $this->app->make(HttpKernel::class);

        $propriete = (new ReflectionClass($kernel))->getProperty('routeMiddleware');
        $propriete->setAccessible(true);

        return $propriete->getValue($kernel);
    }

    public function test_tous_les_alias_de_middleware_pointent_vers_une_classe_existante()
    {
        $aliases = $this->aliasDeMiddleware();

        $this->assertNotEmpty($aliases);

        foreach ($aliases as $alias => $classe) {
            $this->assertTrue(
                class_exists($classe),
                sprintf("L'alias de middleware [%s] pointe vers une classe inexistante : %s", $alias, $classe)
            );
        }
    }

    public function test_les_alias_du_projet_sont_bien_declares_une_seule_fois()
    {
        $fichier = base_path('app/Http/Kernel.php');
        $contenu = file_get_contents($fichier);

        preg_match('/\$routeMiddleware\s*=\s*\[(.*?)\n    \];/s', $contenu, $bloc);

        $this->assertNotEmpty($bloc, 'Le tableau $routeMiddleware est introuvable dans App\Http\Kernel.');

        preg_match_all("/'([a-z.]+)'\s*=>/i", $bloc[1], $declarations);

        $doublons = array_diff_assoc($declarations[1], array_unique($declarations[1]));

        $this->assertSame(
            [],
            $doublons,
            'Alias de middleware déclaré plusieurs fois : ' . implode(', ', $doublons)
        );

        $this->assertContains('guest', $declarations[1]);
        $this->assertContains('role', $declarations[1]);
    }

    public function test_la_page_de_connexion_est_operationnelle_et_l_inscription_publique_est_desactivee()
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertNotFound();
    }
}
