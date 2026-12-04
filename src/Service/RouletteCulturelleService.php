<?php

namespace App\Service;

use App\Entity\Oeuvre;
use App\Repository\OeuvreRepository;

class RouletteCulturelleService
{
    public function __construct(
        private OeuvreRepository $oeuvreRepository
    ) {
    }

    public function tirer(
        ?int $typeId,
        array $collection
    ): ?Oeuvre {
        $oeuvres = $this->oeuvreRepository->search(
            null,
            $typeId
        );

        if (!$oeuvres) {
            return null;
        }

        $nouvelles = array_values(array_filter(
            $oeuvres,
            static fn (Oeuvre $oeuvre) =>
                !in_array($oeuvre->getId(), $collection, true)
        ));

        $selection = $nouvelles ?: $oeuvres;

        return $selection[array_rand($selection)];
    }
}