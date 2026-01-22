<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariFisiSatiri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariFisiSatiri[] $CariFisiSatiri
     */
    protected $CariFisiSatiri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariFisiSatiri[]
     */
    public function getCariFisiSatiri()
    {
      return $this->CariFisiSatiri;
    }

    /**
     * @param CariFisiSatiri[] $CariFisiSatiri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariFisiSatiri
     */
    public function setCariFisiSatiri(array $CariFisiSatiri = null)
    {
      $this->CariFisiSatiri = $CariFisiSatiri;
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
      return isset($this->CariFisiSatiri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariFisiSatiri
     */
    public function offsetGet($offset)
    {
      return $this->CariFisiSatiri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariFisiSatiri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariFisiSatiri[] = $value;
      } else {
        $this->CariFisiSatiri[$offset] = $value;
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
      unset($this->CariFisiSatiri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariFisiSatiri Return the current element
     */
    public function current()
    {
      return current($this->CariFisiSatiri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariFisiSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariFisiSatiri);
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
      reset($this->CariFisiSatiri);
    }

    /**
     * Countable implementation
     *
     * @return CariFisiSatiri Return count of elements
     */
    public function count()
    {
      return count($this->CariFisiSatiri);
    }

}
