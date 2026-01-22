<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariBelgesi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariBelgesi[] $CariBelgesi
     */
    protected $CariBelgesi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariBelgesi[]
     */
    public function getCariBelgesi()
    {
      return $this->CariBelgesi;
    }

    /**
     * @param CariBelgesi[] $CariBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariBelgesi
     */
    public function setCariBelgesi(array $CariBelgesi = null)
    {
      $this->CariBelgesi = $CariBelgesi;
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
      return isset($this->CariBelgesi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariBelgesi
     */
    public function offsetGet($offset)
    {
      return $this->CariBelgesi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariBelgesi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariBelgesi[] = $value;
      } else {
        $this->CariBelgesi[$offset] = $value;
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
      unset($this->CariBelgesi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariBelgesi Return the current element
     */
    public function current()
    {
      return current($this->CariBelgesi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariBelgesi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariBelgesi);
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
      reset($this->CariBelgesi);
    }

    /**
     * Countable implementation
     *
     * @return CariBelgesi Return count of elements
     */
    public function count()
    {
      return count($this->CariBelgesi);
    }

}
