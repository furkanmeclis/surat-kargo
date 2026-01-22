<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfMuhasebeHesabiBakiyesi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var MuhasebeHesabiBakiyesi[] $MuhasebeHesabiBakiyesi
     */
    protected $MuhasebeHesabiBakiyesi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return MuhasebeHesabiBakiyesi[]
     */
    public function getMuhasebeHesabiBakiyesi()
    {
      return $this->MuhasebeHesabiBakiyesi;
    }

    /**
     * @param MuhasebeHesabiBakiyesi[] $MuhasebeHesabiBakiyesi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfMuhasebeHesabiBakiyesi
     */
    public function setMuhasebeHesabiBakiyesi(array $MuhasebeHesabiBakiyesi = null)
    {
      $this->MuhasebeHesabiBakiyesi = $MuhasebeHesabiBakiyesi;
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
      return isset($this->MuhasebeHesabiBakiyesi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return MuhasebeHesabiBakiyesi
     */
    public function offsetGet($offset)
    {
      return $this->MuhasebeHesabiBakiyesi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param MuhasebeHesabiBakiyesi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->MuhasebeHesabiBakiyesi[] = $value;
      } else {
        $this->MuhasebeHesabiBakiyesi[$offset] = $value;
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
      unset($this->MuhasebeHesabiBakiyesi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return MuhasebeHesabiBakiyesi Return the current element
     */
    public function current()
    {
      return current($this->MuhasebeHesabiBakiyesi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->MuhasebeHesabiBakiyesi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->MuhasebeHesabiBakiyesi);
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
      reset($this->MuhasebeHesabiBakiyesi);
    }

    /**
     * Countable implementation
     *
     * @return MuhasebeHesabiBakiyesi Return count of elements
     */
    public function count()
    {
      return count($this->MuhasebeHesabiBakiyesi);
    }

}
