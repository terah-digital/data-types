<?php declare(strict_types=1);


namespace Terah\Types;

use function Terah\Assert\Assert;

/**
 * Class Field
 *
 * @package Terah\Types
 */
class Field
{
    /** @var string */
    public $name            = '';

    /** @var mixed */
    public $default         = null;

    /** @var string */
    public $type            = 'varchar';

    /** @var \Closure */
    public $validator       = null;

    /**
     * Field constructor.
     *
     * @param string   $name
     * @param \Closure $validator
     * @param string   $type
     * @param null     $default
     * @throws \Terah\Assert\AssertionFailedException'
     */
    public function __construct(string $name, string $type, $default, \Closure $validator)
    {
        $this->name             = $name;
        $this->validator        = $validator;
        //Assert($type)->inArray(['int', 'float', 'string', 'bool', 'array', 'object']);
        $this->type             = $type;
        $this->default          = $default;
    }
}