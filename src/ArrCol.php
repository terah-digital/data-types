<?php declare(strict_types=1);

namespace Terah\Types;

class ArrCol extends \ArrayObject implements \JsonSerializable
{
    public function __construct(array $values=[])
    {
        $values                 = ! is_null($values) ? $values : [];
        foreach ( $values as $idx => $value )
        {
            $this->offsetSet($idx, $value);
        }
    }

    public function offsetSet($index, $value)
    {
        $value                  = $value instanceof ArrObj ? $value : new ArrObj($value);
        parent::offsetSet($index, $value);
    }

    public function append($value)
    {
        $value                  = $value instanceof ArrObj ? $value : new ArrObj($value);

        parent::append($value);
    }


    public function jsonSerialize()
    {
        return $this->getArrayCopy();
    }


    public function values() : Arr
    {
        return new Arr(array_values($this->getArrayCopy()));
    }
}