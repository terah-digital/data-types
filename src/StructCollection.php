<?php

namespace Terah\Types;

use function Terah\Assert\Assert;
use function Terah\Assert\Validate;


class StructCollection implements \IteratorAggregate, \JsonSerializable
{
    /** @var Struct[]  */
    protected $data        = [];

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

    public function getEntityType()
    {
        if ( ! $this->entityType )
        {
            $this->entityType = preg_replace('/Collection$/', '', get_called_class());
        }
        return $this->entityType;
    }

    /**
     * @return \ArrayIterator
     */
    public function getIterator()
    {
        return new \ArrayIterator($this->data);
    }

    /**
     * @param Struct $data
     */
    public function append(Struct $data)
    {
        Assert($data)->isInstanceOf($this->entityType);
        $this->data[] = $data;
    }

    /**
     * @return array
     */
    public function jsonSerialize()
    {
        return $this->data;
    }

    /**
     * @return mixed
     */
    public function toArray()
    {
        $data = [];
        foreach ( $this->data as $field => $value )
        {
            $data[$field] = $value->toArray();
        }
        return $data;
    }

    /**
     * @return int
     */
    public function count()
    {
        return count($this->data);
    }
}