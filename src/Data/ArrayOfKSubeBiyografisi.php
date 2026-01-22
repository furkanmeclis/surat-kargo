<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKSubeBiyografisi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KSubeBiyografisi[] $KSubeBiyografisi
     */
    protected $KSubeBiyografisi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KSubeBiyografisi[]
     */
    public function getKSubeBiyografisi()
    {
      return $this->KSubeBiyografisi;
    }

    /**
     * @param KSubeBiyografisi[] $KSubeBiyografisi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKSubeBiyografisi
     */
    public function setKSubeBiyografisi(array $KSubeBiyografisi = null)
    {
      $this->KSubeBiyografisi = $KSubeBiyografisi;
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
      return isset($this->KSubeBiyografisi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KSubeBiyografisi
     */
    public function offsetGet($offset)
    {
      return $this->KSubeBiyografisi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KSubeBiyografisi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KSubeBiyografisi[] = $value;
      } else {
        $this->KSubeBiyografisi[$offset] = $value;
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
      unset($this->KSubeBiyografisi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KSubeBiyografisi Return the current element
     */
    public function current()
    {
      return current($this->KSubeBiyografisi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KSubeBiyografisi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KSubeBiyografisi);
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
      reset($this->KSubeBiyografisi);
    }

    /**
     * Countable implementation
     *
     * @return KSubeBiyografisi Return count of elements
     */
    public function count()
    {
      return count($this->KSubeBiyografisi);
    }

}
