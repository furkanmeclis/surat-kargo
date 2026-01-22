<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfBankaHesabiBakiye implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var BankaHesabiBakiye[] $BankaHesabiBakiye
     */
    protected $BankaHesabiBakiye = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return BankaHesabiBakiye[]
     */
    public function getBankaHesabiBakiye()
    {
      return $this->BankaHesabiBakiye;
    }

    /**
     * @param BankaHesabiBakiye[] $BankaHesabiBakiye
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfBankaHesabiBakiye
     */
    public function setBankaHesabiBakiye(array $BankaHesabiBakiye = null)
    {
      $this->BankaHesabiBakiye = $BankaHesabiBakiye;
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
      return isset($this->BankaHesabiBakiye[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return BankaHesabiBakiye
     */
    public function offsetGet($offset)
    {
      return $this->BankaHesabiBakiye[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param BankaHesabiBakiye $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->BankaHesabiBakiye[] = $value;
      } else {
        $this->BankaHesabiBakiye[$offset] = $value;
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
      unset($this->BankaHesabiBakiye[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return BankaHesabiBakiye Return the current element
     */
    public function current()
    {
      return current($this->BankaHesabiBakiye);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->BankaHesabiBakiye);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->BankaHesabiBakiye);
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
      reset($this->BankaHesabiBakiye);
    }

    /**
     * Countable implementation
     *
     * @return BankaHesabiBakiye Return count of elements
     */
    public function count()
    {
      return count($this->BankaHesabiBakiye);
    }

}
