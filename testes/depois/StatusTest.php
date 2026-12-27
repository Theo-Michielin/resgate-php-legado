<?php

namespace Testes\depois;

use Balcao\Status;
use PHPUnit\Framework\TestCase;

class StatusTest extends TestCase
{
    /** Confere todas as combinações possíveis, e não só algumas. */
    public function testSoMudaParaAEtapaVizinha(): void
    {
        $permitidas = [];
        foreach (Status::cases() as $atual) {
            foreach (Status::cases() as $novo) {
                if ($atual->podeMudarPara($novo)) {
                    $permitidas[] = "$atual->value > $novo->value";
                }
            }
        }

        self::assertSame([
            'recebido > em conserto',
            'em conserto > recebido',
            'em conserto > pronto',
            'pronto > em conserto',
            'pronto > entregue',
            'entregue > pronto',
        ], $permitidas);
    }
}
