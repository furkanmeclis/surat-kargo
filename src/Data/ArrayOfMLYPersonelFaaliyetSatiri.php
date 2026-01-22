<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfMLYPersonelFaaliyetSatiri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var MLYPersonelFaaliyetSatiri[] $MLYPersonelFaaliyetSatiri
     */
    protected $MLYPersonelFaaliyetSatiri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return MLYPersonelFaaliyetSatiri[]
     */
    public function getMLYPersonelFaaliyetSatiri()
    {
      return $this->MLYPersonelFaaliyetSatiri;
    }

    /**
     * @param MLYPersonelFaaliyetSatiri[] $MLYPersonelFaaliyetSatiri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfMLYPersonelFaaliyetSatiri
     */
    public function setMLYPersonelFaaliyetSatiri(array $MLYPersonelFaaliyetSatiri = null)
    {
      $this->MLYPersonelFaaliyetSatiri = $MLYPersonelFaaliyetSatiri;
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
      return isset($this->MLYPersonelFaaliyetSatiri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return MLYPersonelFaaliyetSatiri
     */
    public function offsetGet($offset)
    {
      return $this->MLYPersonelFaaliyetSatiri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param MLYPersonelFaaliyetSatiri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->MLYPersonelFaaliyetSatiri[] = $value;
      } else {
        $this->MLYPersonelFaaliyetSatiri[$offset] = $value;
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
      unset($this->MLYPersonelFaaliyetSatiri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return MLYPersonelFaaliyetSatiri Return the current element
     */
    public function current()
    {
      return current($this->MLYPersonelFaaliyetSatiri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->MLYPersonelFaaliyetSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->MLYPersonelFaaliyetSatiri);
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
      reset($this->MLYPersonelFaaliyetSatiri);
    }

    /**
     * Countable implementation
     *
     * @return MLYPersonelFaaliyetSatiri Return count of elements
     */
    public function count()
    {
      return count($this->MLYPersonelFaaliyetSatiri);
    }

}
