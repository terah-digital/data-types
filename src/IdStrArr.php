<?php declare(strict_types=1);

namespace Terah\Types;


use Terah\Asrt\Asrt;

class IdStrArr extends Arr
{
    /**
     * @param int $index
     * @param string $value
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetSet($index, $value)
    {
        Asrt::that($index)->isInt();
        Asrt::that($value)->isString();

        parent::offsetSet($index, $value);
    }

    /**
     * @param int $index
     * @return string
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetGet($index)
    {
        Asrt::that($index)->isInt();

        return parent::offsetGet($index);
    }
}