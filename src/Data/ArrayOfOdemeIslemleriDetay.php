<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfOdemeIslemleriDetay implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var OdemeIslemleriDetay[] $OdemeIslemleriDetay
     */
    protected $OdemeIslemleriDetay = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return OdemeIslemleriDetay[]
     */
    public function getOdemeIslemleriDetay()
    {
      return $this->OdemeIslemleriDetay;
    }

    /**
     * @param OdemeIslemleriDetay[] $OdemeIslemleriDetay
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfOdemeIslemleriDetay
     */
    public function setOdemeIslemleriDetay(array $OdemeIslemleriDetay = null)
    {
      $this->OdemeIslemleriDetay = $OdemeIslemleriDetay;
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
      return isset($this->OdemeIslemleriDetay[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return OdemeIslemleriDetay
     */
    public function offsetGet($offset)
    {
      return $this->OdemeIslemleriDetay[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param OdemeIslemleriDetay $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->OdemeIslemleriDetay[] = $value;
      } else {
        $this->OdemeIslemleriDetay[$offset] = $value;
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
      unset($this->OdemeIslemleriDetay[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return OdemeIslemleriDetay Return the current element
     */
    public function current()
    {
      return current($this->OdemeIslemleriDetay);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->OdemeIslemleriDetay);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->OdemeIslemleriDetay);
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
      reset($this->OdemeIslemleriDetay);
    }

    /**
     * Countable implementation
     *
     * @return OdemeIslemleriDetay Return count of elements
     */
    public function count()
    {
      return count($this->OdemeIslemleriDetay);
    }

}
