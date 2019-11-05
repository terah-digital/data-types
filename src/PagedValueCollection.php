<?php declare(strict_types=1);

namespace Terah\Types;

use Terah\Asrt\Asrt;

/**
 * Class StructCollection
 *
 * @package Terah\Types
 * @property int limit
 * @property int offset
 * @property int page
 * @property int pages
 * @property array order
 * @property int total
 * @property array filters
 * @property array fields
 * @property StructCollectionInterface data
 */
class PagedValueCollection extends Value
{
    protected function populateSchema() : Value
    {
        $this->schema                       = [];
        $this->schema['limit']              = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('limit')
                ->isInt();

        }, 'int');

        $this->schema['offset']             = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('offset')
                ->isInt();
        }, 'int', 0);

        $this->schema['page']               = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('page')
                ->isInt();
        }, 'int', 1);

        $this->schema['pages']              = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('pages')
                ->isInt();

        }, 'int', 1);

        $this->schema['order']              = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('order')
                ->isArray();

        }, 'array', []);

        $this->schema['total']              = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('total')
                ->isInt();

        }, 'int', 0);

        $this->schema['filters']            = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('filters')
                ->isArray();

        }, 'array', []);

        $this->schema['fields']             = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('fields')
                ->isArray();

        }, 'array', []);

        $this->schema['data']               = new Field(function($value) {

            Asrt::that($value)
                ->nullOr()
                ->level('critical')
                ->fieldName('data')
                ->isInstanceOf(StructCollectionInterface::class);

        }, 'object');

        return $this;
    }

    /**
     * @param StructInterface $data
     */
    public function addToCollection(StructInterface $data)
    {
        $this->offsetGet('data')->append($data);
    }
}


