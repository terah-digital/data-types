<?php

namespace Terah\Types;

use function Terah\Assert\Assert;

class StructCollection extends \ArrayObject implements \IteratorAggregate, \JsonSerializable
{
    /** @var string */
    protected $entityType  = null;

    public function __construct($values=[], $permissive=false)
    {
        $entityType = $this->getEntityType();
        $values     = ! is_null($values) ? $values : [];
        foreach ( $values as $value )
        {
            $value = $value instanceof $entityType ? $value : new $entityType($value, $permissive);
            $this->append($value);
        }
    }

    /**
     * @return mixed|string
     */
    public function getEntityType()
    {
        if ( ! $this->entityType )
        {
            $this->entityType = preg_replace('/Collection$/', '', get_called_class());
        }
        return $this->entityType;
    }

    /**
     * @param $data
     */
    public function append($data)
    {
        Assert($data)->isInstanceOf($this->entityType);
        //$this->data[] = $data;
        parent::append($data);
    }

    /**
     * @return array
     */
    public function jsonSerialize()
    {
        //return $this->data;
        return $this->getArrayCopy();
    }
}