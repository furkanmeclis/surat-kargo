<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKKargo implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KKargo[] $KKargo
     */
    protected $KKargo = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KKargo[]
     */
    public function getKKargo()
    {
      return $this->KKargo;
    }

    /**
     * @param KKargo[] $KKargo
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKKargo
     */
    public function setKKargo(array $KKargo = null)
    {
      $this->KKargo = $KKargo;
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
      return isset($this->KKargo[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KKargo
     */
    public function offsetGet($offset)
    {
      return $this->KKargo[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KKargo $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KKargo[] = $value;
      } else {
        $this->KKargo[$offset] = $value;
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
      unset($this->KKargo[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KKargo Return the current element
     */
    public function current()
    {
      return current($this->KKargo);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KKargo);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KKargo);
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
      reset($this->KKargo);
    }

    /**
     * Countable implementation
     *
     * @return KKargo Return count of elements
     */
    public function count()
    {
      return count($this->KKargo);
    }

}
