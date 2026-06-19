<?php

namespace Meraki\Activity\Contracts;


interface ActivityEvent
{
    public function actor(): ?object;

    public function subject(): ?object;

    public function action(): string;

    public function description(): ?string;

    public function meta(): array;
}