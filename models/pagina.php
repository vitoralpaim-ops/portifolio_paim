<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'ola, visitantes!',
                'descricao' => 'um desenvolvedor de sites e jogos iniciantes.'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre este desenvolvedor aqui',
                'descricao' => 'Conheça mais sobre mim e um pouco dos meus projetos.'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Contato',
                'descricao' => 'meios de contato caso precisem.'
            ]
        ];
 
        return $paginas[$slug] ?? null;
    }
}