<?php declare(strict_types=1);

namespace Terah\Types;


use Terah\Asrt\Asrt;

class IdObjArr extends Arr
{
    /**
     * @param int $index
     * @param object $value
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetSet($index, $value)
    {
        Asrt::that($index)->isInt();
        Asrt::that($value)->isObject();

        parent::offsetSet($index, $value);
    }

    /**
     * @param int $index
     * @return object
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetGet($index)
    {
        Asrt::that($index)->isInt();

        return parent::offsetGet($index);
    }

}