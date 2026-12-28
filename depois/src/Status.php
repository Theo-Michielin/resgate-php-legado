<?php

namespace Balcao;

/** As etapas de uma ordem, na sequência em que acontecem. */
enum Status: string
{
    case Recebido = 'recebido';
    case EmConserto = 'em conserto';
    case Pronto = 'pronto';
    case Entregue = 'entregue';

    public function proximo(): ?self
    {
        return self::cases()[$this->numero()] ?? null;
    }

    public function anterior(): ?self
    {
        return self::cases()[$this->numero() - 2] ?? null;
    }

    /** Avança uma etapa por vez. Voltar uma também é permitido, para corrigir um engano. */
    public function podeMudarPara(self $novo): bool
    {
        return $novo === $this->proximo() || $novo === $this->anterior();
    }

    /** Número da etapa: 1 para recebido, 4 para entregue. */
    public function numero(): int
    {
        return (int) array_search($this, self::cases(), true) + 1;
    }
}
