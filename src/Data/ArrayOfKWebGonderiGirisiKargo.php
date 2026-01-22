<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKWebGonderiGirisiKargo implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KWebGonderiGirisiKargo[] $KWebGonderiGirisiKargo
     */
    protected $KWebGonderiGirisiKargo = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KWebGonderiGirisiKargo[]
     */
    public function getKWebGonderiGirisiKargo()
    {
      return $this->KWebGonderiGirisiKargo;
    }

    /**
     * @param KWebGonderiGirisiKargo[] $KWebGonderiGirisiKargo
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKWebGonderiGirisiKargo
     */
    public function setKWebGonderiGirisiKargo(array $KWebGonderiGirisiKargo = null)
    {
      $this->KWebGonderiGirisiKargo = $KWebGonderiGirisiKargo;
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
      return isset($this->KWebGonderiGirisiKargo[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KWebGonderiGirisiKargo
     */
    public function offsetGet($offset)
    {
      return $this->KWebGonderiGirisiKargo[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KWebGonderiGirisiKargo $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KWebGonderiGirisiKargo[] = $value;
      } else {
        $this->KWebGonderiGirisiKargo[$offset] = $value;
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
      unset($this->KWebGonderiGirisiKargo[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KWebGonderiGirisiKargo Return the current element
     */
    public function current()
    {
      return current($this->KWebGonderiGirisiKargo);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KWebGonderiGirisiKargo);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KWebGonderiGirisiKargo);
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
      reset($this->KWebGonderiGirisiKargo);
    }

    /**
     * Countable implementation
     *
     * @return KWebGonderiGirisiKargo Return count of elements
     */
    public function count()
    {
      return count($this->KWebGonderiGirisiKargo);
    }

}
