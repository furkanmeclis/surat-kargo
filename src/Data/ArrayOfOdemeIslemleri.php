<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfOdemeIslemleri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var OdemeIslemleri[] $OdemeIslemleri
     */
    protected $OdemeIslemleri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return OdemeIslemleri[]
     */
    public function getOdemeIslemleri()
    {
      return $this->OdemeIslemleri;
    }

    /**
     * @param OdemeIslemleri[] $OdemeIslemleri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfOdemeIslemleri
     */
    public function setOdemeIslemleri(array $OdemeIslemleri = null)
    {
      $this->OdemeIslemleri = $OdemeIslemleri;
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
      return isset($this->OdemeIslemleri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return OdemeIslemleri
     */
    public function offsetGet($offset)
    {
      return $this->OdemeIslemleri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param OdemeIslemleri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->OdemeIslemleri[] = $value;
      } else {
        $this->OdemeIslemleri[$offset] = $value;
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
      unset($this->OdemeIslemleri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return OdemeIslemleri Return the current element
     */
    public function current()
    {
      return current($this->OdemeIslemleri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->OdemeIslemleri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->OdemeIslemleri);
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
      reset($this->OdemeIslemleri);
    }

    /**
     * Countable implementation
     *
     * @return OdemeIslemleri Return count of elements
     */
    public function count()
    {
      return count($this->OdemeIslemleri);
    }

}
