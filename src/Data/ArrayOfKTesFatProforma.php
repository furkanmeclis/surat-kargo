<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKTesFatProforma implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KTesFatProforma[] $KTesFatProforma
     */
    protected $KTesFatProforma = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KTesFatProforma[]
     */
    public function getKTesFatProforma()
    {
      return $this->KTesFatProforma;
    }

    /**
     * @param KTesFatProforma[] $KTesFatProforma
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKTesFatProforma
     */
    public function setKTesFatProforma(array $KTesFatProforma = null)
    {
      $this->KTesFatProforma = $KTesFatProforma;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->KTesFatProforma[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KTesFatProforma
     */
    public function offsetGet($offset)
    {
      return $this->KTesFatProforma[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KTesFatProforma $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KTesFatProforma[] = $value;
      } else {
        $this->KTesFatProforma[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->KTesFatProforma[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KTesFatProforma Return the current element
     */
    public function current()
    {
      return current($this->KTesFatProforma);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KTesFatProforma);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KTesFatProforma);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->KTesFatProforma);
    }

    /**
     * Countable implementation
     *
     * @return KTesFatProforma Return count of elements
     */
    public function count()
    {
      return count($this->KTesFatProforma);
    }

}
