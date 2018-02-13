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
    /** @var mixed */
    public $default     = null;

    /** @var string */
    public $type        = 'string';

    /** @var \Closure */
    public $validator   = null;

    /**
     * Field constructor.
     *
     * @param \Closure $validator
     * @param string   $type
     * @param null     $default
     */
    public function __construct(\Closure $validator, string $type='string', $default=null)
    {
        $this->validator    = $validator;
        Assert($type)->inArray(['int', 'float', 'string', 'bool', 'array', 'object']);
        $this->type         = $type;
        $this->default      = $default;
    }
}