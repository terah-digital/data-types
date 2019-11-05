<?php declare(strict_types=1);

namespace Terah\Types;


use Terah\Asrt\Asrt;

class IntArr extends Arr
{
    /**
     * @param int $index
     * @param int $value
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetSet($index, $value)
    {
        Asrt::that($index)->isInt();
        Asrt::that($value)->isInt();

        parent::offsetSet($index, $value);
    }
}