<?php declare(strict_types=1);

namespace Terah\Types\Tests;

require_once __DIR__ . '/../../../autoload.php';
require_once 'ExampleDTO.php';

class DTOTest extends \PHPUnit_Framework_TestCase
{
    protected $validData = [
        'id'    => 234,
        'name'  => 'Fred Flintstone',
        'email' => 'fred@example.com',
    ];

    public function testConstructor()
    {
        $value = new ExampleDTO();
        $this->assertEquals([], $value->getArrayCopy());
    }

    public function testTypeIsStdClass()
    {
        $value = new ExampleDTO();
        $value = $this->typeTest($value);

    }

    protected function typeTest($obj)
    {
        return $obj;
    }

    public function testEmptyFactory()
    {
        $value = ExampleDTO::factory();
        $this->assertEquals([], $value->getArrayCopy());
    }

    public function testNotEmptyFactory()
    {
        $value = ExampleDTO::factory($this->validData);
        $this->assertEquals($this->validData, $value->getArrayCopy());
    }

    public function testPropertySetting()
    {
        $value              = new ExampleDTO();
        $value->id          = $this->validData['id'];
        $value->name        = $this->validData['name'];
        $value->email       = $this->validData['email'];
        $this->assertEquals($this->validData, $value->getArrayCopy());
    }

    public function testArraySetting()
    {
        $value              = new ExampleDTO();
        $value['id']        = $this->validData['id'];
        $value['name']      = $this->validData['name'];
        $value['email']     = $this->validData['email'];
        $this->assertEquals($this->validData, $value->getArrayCopy());
    }

    public function testPropertyGetting()
    {
        $value = new ExampleDTO($this->validData);
        $this->assertEquals($this->validData['id'], $value->id);
        $this->assertEquals($this->validData['name'], $value->name);
        $this->assertEquals($this->validData['email'], $value->email);
        $this->assertEquals($this->validData, $value->getArrayCopy());
    }

    public function testArrayGetting()
    {
        $value = new ExampleDTO($this->validData);
        $this->assertEquals($this->validData['id'], $value['id']);
        $this->assertEquals($this->validData['name'], $value['name']);
        $this->assertEquals($this->validData['email'], $value['email']);
        $this->assertEquals($this->validData, $value->getArrayCopy());
    }

    public function testJsonSerialise()
    {
        $value = new ExampleDTO($this->validData);
        $this->assertEquals($this->validData['id'], $value['id']);
        $this->assertEquals($this->validData['name'], $value['name']);
        $this->assertEquals($this->validData['email'], $value['email']);
        $this->assertEquals(json_encode($this->validData, JSON_PRETTY_PRINT), json_encode($value->getArrayCopy(), JSON_PRETTY_PRINT));
    }

    public function testPropertyValidationThrowsException()
    {
        $callback = function() {

            $value = new ExampleDTO($this->validData);
            $value->email = 'asdfasdf';
        };
        $this->assertException($callback, 'Terah\Assert\AssertionFailedException');
    }

    public function testArrayValidationThrowsException()
    {
        $callback = function() {

            $value = new ExampleDTO($this->validData);
            $value['email'] = 'asdfasdf';
        };
        $this->assertException($callback, 'Terah\Assert\AssertionFailedException');
    }

    public function testMissingPropertyThrowsException()
    {
        $callback = function() {

            $value = new ExampleDTO($this->validData);
            $value->notExists = 'asdfasdf';
        };
        $this->assertException($callback, 'Terah\Assert\AssertionFailedException');
    }

    public function testMissingArrayThrowsException()
    {
        $callback = function() {

            $value = new ExampleDTO($this->validData);
            $value['notExists'] = 'asdfasdf';
        };
        $this->assertException($callback, 'Terah\Assert\AssertionFailedException');
    }

    protected function assertException(callable $callback, $expectedException = 'Exception', $expectedCode = null, $expectedMessage = null)
    {
        if ( ! class_exists($expectedException) && !interface_exists($expectedException) )
        {
            $this->fail("An exception of type '$expectedException' does not exist.");
        }

        try {
            $callback();
        }
        catch (\Exception $e)
        {
            $class      = get_class($e);
            $message    = $e->getMessage();
            $code       = $e->getCode();

            $extraInfo  = $message ? " (message was $message, code was $code)" : ($code ? " (code was $code)" : '');
            $this->assertInstanceOf($expectedException, $e, "Failed asserting the class of exception$extraInfo.");

            if ( $expectedCode !== null )
            {
                $this->assertEquals($expectedCode, $code, "Failed asserting code of thrown $class.");
            }
            if ( $expectedMessage !== null )
            {
                $this->assertContains($expectedMessage, $message, "Failed asserting the message of thrown $class.");
            }
            return;
        }

        $extraInfo = $expectedException !== 'Exception' ? " of type $expectedException" : '';
        $this->fail("Failed asserting that exception$extraInfo was thrown.");
    }
}
