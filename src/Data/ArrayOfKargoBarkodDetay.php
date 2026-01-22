<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKargoBarkodDetay implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KargoBarkodDetay[] $KargoBarkodDetay
     */
    protected $KargoBarkodDetay = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KargoBarkodDetay[]
     */
    public function getKargoBarkodDetay()
    {
      return $this->KargoBarkodDetay;
    }

    /**
     * @param KargoBarkodDetay[] $KargoBarkodDetay
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKargoBarkodDetay
     */
    public function setKargoBarkodDetay(array $KargoBarkodDetay = null)
    {
      $this->KargoBarkodDetay = $KargoBarkodDetay;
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
      return isset($this->KargoBarkodDetay[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KargoBarkodDetay
     */
    public function offsetGet($offset)
    {
      return $this->KargoBarkodDetay[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KargoBarkodDetay $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KargoBarkodDetay[] = $value;
      } else {
        $this->KargoBarkodDetay[$offset] = $value;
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
      unset($this->KargoBarkodDetay[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KargoBarkodDetay Return the current element
     */
    public function current()
    {
      return current($this->KargoBarkodDetay);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KargoBarkodDetay);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KargoBarkodDetay);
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
      reset($this->KargoBarkodDetay);
    }

    /**
     * Countable implementation
     *
     * @return KargoBarkodDetay Return count of elements
     */
    public function count()
    {
      return count($this->KargoBarkodDetay);
    }

}
