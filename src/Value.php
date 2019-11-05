<?php declare(strict_types=1);


namespace Terah\Types;

use Phalcon\Filter;
use Terah\Asrt\Asrt;
use Terah\Assert\AssertionFailedException;
use JsonSerializable;
use ArrayObject;

/**
 * Class FieldCollection
 *
 * @package Terah\Types
 */
abstract class Value extends ArrayObject implements JsonSerializable
{
    /** @var Field[]  */
    protected $schema   = [];

    protected $errors   = [];

    /**
     * DTO constructor.
     *
     * @param array $input
     */
    public function __construct(array $input=[])
    {
        $input              = $input ?: [];
        $this->populateSchema();
        parent::__construct([], \ArrayObject::STD_PROP_LIST|\ArrayObject::ARRAY_AS_PROPS);
        $this->setByArray($input);
    }

    abstract protected function populateSchema() : Value;

    /**
     * @param array $data
     * @return Value
     */
    public function setByArray(array $data) : Value
    {
        $this->clearErrors();
        $filter             = new Filter();
        foreach ( $this->schema as $fieldName => $fieldObj )
        {
            $this->offsetSet($fieldName, $fieldObj->getDefault());
            if ( ! isset($data[$fieldName]) )
            {
                continue;
            }
            $value              = is_string($data[$fieldName]) ? $filter->sanitize($data[$fieldName], ['striptags', 'trim']) : $data[$fieldName];
            /** @var Field $fieldObj */
            $fieldObj           = $this->schema[$fieldName];
            switch ( $fieldObj->getType() )
            {
                case 'int':

                    $this->offsetSet($fieldName, is_numeric($value) ? (int)$value : $value);

                    continue;

                case 'float':

                    $this->offsetSet($fieldName, is_numeric($value) ? (float)$value : $value);

                    continue;

                case 'bool':

                    $this->offsetSet($fieldName, is_numeric($value) || is_bool($value) ? (bool)$value : $value);

                    continue;

                default:

                    $this->offsetSet($fieldName, $value);

                    continue;
            }
        }

        return $this;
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
    public function clearErrors() : Value
    {
        $this->errors = [];

        return $this;
    }

    /**
     * @param mixed $index
     * @param mixed $value
     */
    public function offsetSet($index, $value)
    {
        Asrt::that($index)->isString('The property name must be a ')->notEmpty('The property name must not be empty');
        Asrt::that($this->schema)->keyExists($index, get_called_class() . ' does not contain the property "%s"');
        parent::offsetSet($index, $value);
    }

    /**
     * @param mixed $index
     * @return mixed
     */
    public function offsetGet($index)
    {
        Asrt::that($index)->isString('The property name must be a string')->notEmpty('The property name must not be empty');
        Asrt::that($this->schema)->keyExists($index, get_called_class() . ' does not contain the property "%s"');

        return parent::offsetGet($index);
    }

    /**
     * @return bool
     */
    public function validate() : bool
    {
        $this->errors = [];
        foreach ( $this->getArrayCopy() as $field => $value )
        {
            $callback = $this->schema[$field]->getValidator() ?? function($value) {};
            try
            {
                $callback->__invoke($value);
            }
            catch ( AssertionFailedException $e )
            {
                $this->setError($field, $e->getMessage());
            }
        }

        return empty($this->errors);
    }

    /**
     * @param string $field
     * @param string $error
     * @return Value
     */
    public function setError(string $field, string $error) : Value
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
     * @return string
     */
    public function getErrorsAsString() : string
    {
        $errors = [];
        foreach ( $this->errors as $field => $message )
        {
            $errorMessage = implode("\n",$message);

            array_push($errors, "{$field}: {$errorMessage}");
        }

        return implode("\n", $errors);
    }

    /**
     * @return array
     */
    public function jsonSerialize()
    {
        return $this->getArrayCopy();
    }

    /**
     * @return array
     */
    public function getSetValues() : array
    {
        $setValues = $this->getArrayCopy();
        foreach ( $setValues as $field => $value )
        {
            if ( is_null($value) )
            {
                unset($setValues[$field]);
            }
        }

        return $setValues;
    }

    /**
     * @return string
     */
    public function getSetValuesToJson() : string
    {
        return json_encode($this->getSetValues());
    }
}