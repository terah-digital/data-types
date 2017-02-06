<?php declare(strict_types=1);

namespace Terah\Types;

use function Terah\Assert\Assert;

/**
 * Class StructCollection
 *
 * @package Terah\Types
 */
class StructCollection extends \ArrayObject implements \IteratorAggregate, \JsonSerializable
{
    /** @var string */
    protected $entityType  = null;

    /**
     * StructCollection constructor.
     *
     * @param array $values
     * @param bool  $permissive
     */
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
     * @param array   $data
     * @param string|array $types
     * @param bool|false $permissive
     * @return array
     */
    public function filterData(array $data, $types=null, $permissive=false)
    {
        foreach ( $data as $idx => $object )
        {
            /** @var Struct $struct */
            $entityType     = $this->getEntityType();
            $struct         = new $entityType();
            $data[$idx]     = $struct->filterData($object, $types, $permissive);
        }

        return $data;
    }

    /**
     * @param bool $hard
     * @return $this
     */
    public function reset($hard=false)
    {
        foreach ( $this->getArrayCopy() as $struct )
        {
            /** @var Struct $struct */
            $struct->reset($hard);
        }
        return $this;
    }

    /**
     * @return bool
     */
    public function isUnchanged()
    {
        foreach ( $this->getArrayCopy() as $struct )
        {
            /** @var Struct $struct */
            if ( ! $struct->isUnchanged() )
            {
                return false;
            }
        }
        return true;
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