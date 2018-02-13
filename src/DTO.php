<?php declare(strict_types=1);

namespace Terah\Types;

use Terah\Assert\Assert;

class DTO extends \ArrayObject implements \JsonSerializable
{
    /** @var array */
    protected $defaults     = [];

    /** @var \Closure[] */
    protected $schema       = [];

    /**
     * DTO constructor.
     *
     * @param array|null|object $input
     */
    public function __construct($input=[])
    {
        $input = array_merge($this->defaults, (array)$input);
        $this->populateSchema();
        parent::__construct($input, \ArrayObject::STD_PROP_LIST|\ArrayObject::ARRAY_AS_PROPS);
    }

    /**
     * @param mixed $index
     * @param mixed $value
     */
    public function offsetSet($index, $value)
    {
        $this->validate($index, $value);
        parent::offsetSet($index, $value);
    }

    /**
     * @param mixed $index
     * @return mixed
     */
    public function offsetGet($index)
    {
        $this->assert($index)->string('The property name must be a string')->notEmpty('The property name must not be empty');
        $this->assert($this->schema)->keyExists($index, get_class() . ' does not contain the property "%s"');

        return parent::offsetGet($index);
    }

    /**
     * @param $name
     * @param $value
     * @return bool|mixed
     */
    public function validate(string $name, $value)
    {
        $this->assert($name)->string('The property name must be a string')->notEmpty('The property name must not be empty');
        $this->assert($this->schema)->keyExists($name, get_class() . ' does not contain the property "%s"');
        if ( $this->schema[$name] instanceof \Closure )
        {
            return $this->schema[$name]->__invoke($name, $value);
        }

        return true;
    }

    /**
     * @return array
     */
    public function jsonSerialize() : array
    {
        return $this->getArrayCopy();
    }

    /**
     * @return $this
     */
    protected function populateSchema() : DTO
    {
        $this->schema = [];

        return $this;
    }

    /**
     * @param array|\stdClass|null $data
     * @return static
     */
    static public function factory($data=[])
    {
        return new static($data);
    }

    /**
     * @param $value
     * @return Assert
     */
    protected function assert($value) : Assert
    {
        return new Assert($value);
    }

    public function serialize()
    {
        unset($this->schema);

        return serialize($this->getArrayCopy());
    }

    /**
     * @param string $serialized
     */
    public function unserialize($serialized)
    {
        $this->setFlags(\ArrayObject::STD_PROP_LIST|\ArrayObject::ARRAY_AS_PROPS);
        $this->populateSchema();
        $this->exchangeArray(unserialize($serialized));
    }
}
