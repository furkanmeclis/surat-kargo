<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfOkutmaBilgisi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var OkutmaBilgisi[] $OkutmaBilgisi
     */
    protected $OkutmaBilgisi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return OkutmaBilgisi[]
     */
    public function getOkutmaBilgisi()
    {
      return $this->OkutmaBilgisi;
    }

    /**
     * @param OkutmaBilgisi[] $OkutmaBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfOkutmaBilgisi
     */
    public function setOkutmaBilgisi(array $OkutmaBilgisi = null)
    {
      $this->OkutmaBilgisi = $OkutmaBilgisi;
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
      return isset($this->OkutmaBilgisi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return OkutmaBilgisi
     */
    public function offsetGet($offset)
    {
      return $this->OkutmaBilgisi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param OkutmaBilgisi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->OkutmaBilgisi[] = $value;
      } else {
        $this->OkutmaBilgisi[$offset] = $value;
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
      unset($this->OkutmaBilgisi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return OkutmaBilgisi Return the current element
     */
    public function current()
    {
      return current($this->OkutmaBilgisi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->OkutmaBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->OkutmaBilgisi);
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
      reset($this->OkutmaBilgisi);
    }

    /**
     * Countable implementation
     *
     * @return OkutmaBilgisi Return count of elements
     */
    public function count()
    {
      return count($this->OkutmaBilgisi);
    }

}
