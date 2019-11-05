<?php declare(strict_types=1);

namespace Terah\Types;


use Terah\Asrt\Asrt;

class Arr extends ArrObj
{
    // Keys can only be numeric
    public function __construct($input=[], int $flags=3, string $iterator_class="ArrayIterator")
    {
        parent::__construct([], $flags, $iterator_class);
        $input                  = $input instanceof \ArrayObject ? $input->getArrayCopy() : $input;
        Asrt::that($input)->isTraversable();

        foreach ( $input as $key => $value )
        {
            $this->offsetSet($key, $value);
        }
    }

    /**
     * @return IntArr
     */
    public function keys() : Arr
    {
        return parent::keys();
    }

    /**
     * @param int $index
     * @param mixed $value
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function offsetSet($index, $value)
    {
        Asrt::that($index)->isInt();

        parent::offsetSet($index, $value);
    }

    /**
     * @param int $index
     * @return mixed
     */
    public function offsetGet($index)
    {
        Asrt::that($index)->isInt();

        return parent::offsetGet($index);
    }
}