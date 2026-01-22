<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKSozlesmeBolge implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KSozlesmeBolge[] $KSozlesmeBolge
     */
    protected $KSozlesmeBolge = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KSozlesmeBolge[]
     */
    public function getKSozlesmeBolge()
    {
      return $this->KSozlesmeBolge;
    }

    /**
     * @param KSozlesmeBolge[] $KSozlesmeBolge
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKSozlesmeBolge
     */
    public function setKSozlesmeBolge(array $KSozlesmeBolge = null)
    {
      $this->KSozlesmeBolge = $KSozlesmeBolge;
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
      return isset($this->KSozlesmeBolge[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KSozlesmeBolge
     */
    public function offsetGet($offset)
    {
      return $this->KSozlesmeBolge[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KSozlesmeBolge $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KSozlesmeBolge[] = $value;
      } else {
        $this->KSozlesmeBolge[$offset] = $value;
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
      unset($this->KSozlesmeBolge[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KSozlesmeBolge Return the current element
     */
    public function current()
    {
      return current($this->KSozlesmeBolge);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KSozlesmeBolge);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KSozlesmeBolge);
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
      reset($this->KSozlesmeBolge);
    }

    /**
     * Countable implementation
     *
     * @return KSozlesmeBolge Return count of elements
     */
    public function count()
    {
      return count($this->KSozlesmeBolge);
    }

}
