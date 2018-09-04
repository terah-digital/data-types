<?php declare(strict_types=1);

namespace Terah\Types;

use Terah\Assert\Assert;
use ArrayObject;
use JsonSerializable;
use Terah\Assert\AssertionFailedException;

class DTO extends ArrayObject implements JsonSerializable
{
    protected $errors           = [];

    protected $validateOnSet    = true;

    /**
     * DTO constructor.
     *
     * @param array|\stdClass $input
     * @param bool  $skipExtraFields
     */
    public function __construct($input=[], bool $skipExtraFields=false)
    {
        $this->setFlags(ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS);
        $this->populateSchema();
        $this->populateValues((array)$input, $skipExtraFields);
    }

    /**
     * @param array $input
     * @param bool  $skipExtraFields
     */
    public function populateValues(array $input=[], bool $skipExtraFields=false)
    {
        $input                  = $input ?: [];
        foreach ( $input as $field => $value )
        {
            if ( $skipExtraFields && ! $this->offsetExists($field) )
            {
                continue;
            }
            $this->offsetSet($field, $value);
        }
    }

    /**
     * @param mixed $index
     * @param mixed $value
     */
    public function offsetSet($index, $value)
    {
        if ( $value instanceof Field )
        {
            parent::offsetSet($index, $value);

            return;
        }
        $this->getField($index)->setValue($value);
        if ( $this->validateOnSet )
        {
            $this->getField($index)->validate();
        }
    }

    /**
     * @param mixed $index
     * @return mixed
     */
    public function offsetGet($index)
    {
        return $this->getField($index)->getValue();
    }


    public function addField(Field $field) : DTO
    {
        $name                   = $field->getName();
        $this->assert($name)->notEmpty();
        parent::offsetSet($name, $field);

        return $this;
    }


    public function getField(string $name) : Field
    {
        $this->assert($name)->string('The property name must be a string')->notEmpty('The property name must not be empty');
        $this->assert($this->offsetExists($name))->true(get_called_class() . " does not contain the property ({$name})");

        return parent::offsetGet($name);
    }


    /**
     * @return Field[]
     */
    public function getFields() : array
    {
        return $this->getArrayCopy();
    }


    public function validate() : bool
    {
        foreach ( $this->getFields() as $fieldName => $field )
        {
            try
            {
                $field->validate();
            }
            catch ( AssertionFailedException $e )
            {
                $this->setError($fieldName, $e->getMessage());
            }
        }

        return empty($this->errors);
    }


    public function jsonSerialize()
    {
        return $this->toArray();
    }


    public function toArray() : array
    {
        $data                   = [];
        foreach ( $this->getFields() as $fieldName => $field )
        {
            $value                  = $field->getValue();
            $data[$fieldName]       = $value instanceof DTO ? $value->toArray() : $value;
            // @todo: make this a recursive function
        }

        return $data;
    }


    protected function populateSchema() : DTO
    {
        $this->exchangeArray([]);

        return $this;
    }

    /**
     * @param bool $getForeign
     * @return Field[]
     */
    public function getSchema(bool $getForeign=false) : array
    {
        $fields                 = $this->getArrayCopy();
        if ( ! $getForeign )
        {
            $fields                 = array_filter($fields, function(Field $field) {

                return ! in_array($field->getType(), ['collection', 'foreign']);
            });
        }

        return $fields;
    }

    /**
     * @param array $data
     * @param bool  $skipExtraFields
     * @return static
     */
    static public function factory($data=[], bool $skipExtraFields=false)
    {
        return new static($data, $skipExtraFields);
    }

    /**
     * @param        $value
     * @param string $name
     * @param int    $code
     * @param string $error
     * @param string $level
     * @return Assert
     */
    protected function assert($value, $name='', $code=0, $error='', $level=Assert::WARNING)
    {
        return Assert::that($value, $name, $code, $error, $level);
    }

    /**
     * @return string
     */
    public function serialize()
    {
        return serialize($this->toArray());
    }

    /**
     * @param string $serialized
     */
    public function unserialize($serialized)
    {
        $this->setFlags(\ArrayObject::STD_PROP_LIST|\ArrayObject::ARRAY_AS_PROPS);
        $this->exchangeArray([]);
        $this->populateSchema();
        $this->populateValues(unserialize($serialized));
    }

    public function __toString()
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }

    /**
     * @param string $field
     * @param string $error
     * @return DTO
     */
    public function setError(string $field, string $error) : DTO
    {
        $this->errors[$field][] = $error;

        return $this;
    }

    /**
     * @return array
     */
    public function getErrors() : array
    {
        return $this->errors;
    }

    /**
     * @return bool
     */
    public function hasErrors() : bool
    {
        return ! empty($this->errors);
    }

    /**
     * @return $this
     */
    public function clearErrors()
    {
        $this->errors = [];

        return $this;
    }
}
