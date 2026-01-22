<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariHesabiBakiye implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariHesabiBakiye[] $CariHesabiBakiye
     */
    protected $CariHesabiBakiye = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariHesabiBakiye[]
     */
    public function getCariHesabiBakiye()
    {
      return $this->CariHesabiBakiye;
    }

    /**
     * @param CariHesabiBakiye[] $CariHesabiBakiye
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariHesabiBakiye
     */
    public function setCariHesabiBakiye(array $CariHesabiBakiye = null)
    {
      $this->CariHesabiBakiye = $CariHesabiBakiye;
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
      return isset($this->CariHesabiBakiye[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariHesabiBakiye
     */
    public function offsetGet($offset)
    {
      return $this->CariHesabiBakiye[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariHesabiBakiye $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariHesabiBakiye[] = $value;
      } else {
        $this->CariHesabiBakiye[$offset] = $value;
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
      unset($this->CariHesabiBakiye[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariHesabiBakiye Return the current element
     */
    public function current()
    {
      return current($this->CariHesabiBakiye);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariHesabiBakiye);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariHesabiBakiye);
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
      reset($this->CariHesabiBakiye);
    }

    /**
     * Countable implementation
     *
     * @return CariHesabiBakiye Return count of elements
     */
    public function count()
    {
      return count($this->CariHesabiBakiye);
    }

}
