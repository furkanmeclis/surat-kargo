<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKEkHizmet implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KEkHizmet[] $KEkHizmet
     */
    protected $KEkHizmet = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KEkHizmet[]
     */
    public function getKEkHizmet()
    {
      return $this->KEkHizmet;
    }

    /**
     * @param KEkHizmet[] $KEkHizmet
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKEkHizmet
     */
    public function setKEkHizmet(array $KEkHizmet = null)
    {
      $this->KEkHizmet = $KEkHizmet;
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
      return isset($this->KEkHizmet[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KEkHizmet
     */
    public function offsetGet($offset)
    {
      return $this->KEkHizmet[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KEkHizmet $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KEkHizmet[] = $value;
      } else {
        $this->KEkHizmet[$offset] = $value;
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
      unset($this->KEkHizmet[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KEkHizmet Return the current element
     */
    public function current()
    {
      return current($this->KEkHizmet);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KEkHizmet);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KEkHizmet);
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
      reset($this->KEkHizmet);
    }

    /**
     * Countable implementation
     *
     * @return KEkHizmet Return count of elements
     */
    public function count()
    {
      return count($this->KEkHizmet);
    }

}
