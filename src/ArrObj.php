<?php declare(strict_types=1);

namespace Terah\Types;


use Terah\Asrt\Asrt;

class ArrObj extends \ArrayObject implements \JsonSerializable
{
    public function __construct($input=[], int $flags=3, string $iterator_class="ArrayIterator")
    {
        $input                  = $input instanceof \ArrayObject ? $input->getArrayCopy() : $input;
        parent::__construct($input, $flags, $iterator_class);
    }


    public function has($value) : bool
    {
        return in_array($value, $this->getArrayCopy());
    }


    /**
     * @param array|\ArrayObject|\stdClass $data
     * @throws \Terah\Assert\AssertionFailedException
     */
    public function merge($data)
    {
        if ( is_object($data) )
        {
            $data                   = $data instanceof \ArrayObject ? $data->getArrayCopy() : (array)$data;
        }
        Asrt::that($data)->isArray();
        $this->exchangeArray(array_merge($this->getArrayCopy(), $data));
    }


    public function keys() : Arr
    {
        return new Arr(array_keys($this->getArrayCopy()));
    }


    public function keyExist($key) : bool
    {
        return $this->offsetExists($key);
    }


    public function values() : Arr
    {
        return new Arr(array_values($this->getArrayCopy()));
    }


    public function jsonSerialize()
    {
        return $this->getArrayCopy();
    }

    public function offsetUnset($index)
    {
        if ( $this->offsetExists($index) )
        {
            parent::offsetUnset($index);
        }
    }
}