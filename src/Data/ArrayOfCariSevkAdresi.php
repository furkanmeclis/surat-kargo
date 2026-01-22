<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariSevkAdresi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariSevkAdresi[] $CariSevkAdresi
     */
    protected $CariSevkAdresi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariSevkAdresi[]
     */
    public function getCariSevkAdresi()
    {
      return $this->CariSevkAdresi;
    }

    /**
     * @param CariSevkAdresi[] $CariSevkAdresi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariSevkAdresi
     */
    public function setCariSevkAdresi(array $CariSevkAdresi = null)
    {
      $this->CariSevkAdresi = $CariSevkAdresi;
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
      return isset($this->CariSevkAdresi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariSevkAdresi
     */
    public function offsetGet($offset)
    {
      return $this->CariSevkAdresi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariSevkAdresi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariSevkAdresi[] = $value;
      } else {
        $this->CariSevkAdresi[$offset] = $value;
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
      unset($this->CariSevkAdresi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariSevkAdresi Return the current element
     */
    public function current()
    {
      return current($this->CariSevkAdresi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariSevkAdresi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariSevkAdresi);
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
      reset($this->CariSevkAdresi);
    }

    /**
     * Countable implementation
     *
     * @return CariSevkAdresi Return count of elements
     */
    public function count()
    {
      return count($this->CariSevkAdresi);
    }

}
