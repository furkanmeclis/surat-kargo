<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKasaHesabiBakiye implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KasaHesabiBakiye[] $KasaHesabiBakiye
     */
    protected $KasaHesabiBakiye = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KasaHesabiBakiye[]
     */
    public function getKasaHesabiBakiye()
    {
      return $this->KasaHesabiBakiye;
    }

    /**
     * @param KasaHesabiBakiye[] $KasaHesabiBakiye
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKasaHesabiBakiye
     */
    public function setKasaHesabiBakiye(array $KasaHesabiBakiye = null)
    {
      $this->KasaHesabiBakiye = $KasaHesabiBakiye;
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
      return isset($this->KasaHesabiBakiye[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KasaHesabiBakiye
     */
    public function offsetGet($offset)
    {
      return $this->KasaHesabiBakiye[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KasaHesabiBakiye $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KasaHesabiBakiye[] = $value;
      } else {
        $this->KasaHesabiBakiye[$offset] = $value;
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
      unset($this->KasaHesabiBakiye[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KasaHesabiBakiye Return the current element
     */
    public function current()
    {
      return current($this->KasaHesabiBakiye);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KasaHesabiBakiye);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KasaHesabiBakiye);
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
      reset($this->KasaHesabiBakiye);
    }

    /**
     * Countable implementation
     *
     * @return KasaHesabiBakiye Return count of elements
     */
    public function count()
    {
      return count($this->KasaHesabiBakiye);
    }

}
