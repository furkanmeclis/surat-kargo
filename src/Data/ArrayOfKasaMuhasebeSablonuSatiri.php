<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKasaMuhasebeSablonuSatiri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KasaMuhasebeSablonuSatiri[] $KasaMuhasebeSablonuSatiri
     */
    protected $KasaMuhasebeSablonuSatiri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KasaMuhasebeSablonuSatiri[]
     */
    public function getKasaMuhasebeSablonuSatiri()
    {
      return $this->KasaMuhasebeSablonuSatiri;
    }

    /**
     * @param KasaMuhasebeSablonuSatiri[] $KasaMuhasebeSablonuSatiri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKasaMuhasebeSablonuSatiri
     */
    public function setKasaMuhasebeSablonuSatiri(array $KasaMuhasebeSablonuSatiri = null)
    {
      $this->KasaMuhasebeSablonuSatiri = $KasaMuhasebeSablonuSatiri;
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
      return isset($this->KasaMuhasebeSablonuSatiri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KasaMuhasebeSablonuSatiri
     */
    public function offsetGet($offset)
    {
      return $this->KasaMuhasebeSablonuSatiri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KasaMuhasebeSablonuSatiri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KasaMuhasebeSablonuSatiri[] = $value;
      } else {
        $this->KasaMuhasebeSablonuSatiri[$offset] = $value;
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
      unset($this->KasaMuhasebeSablonuSatiri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KasaMuhasebeSablonuSatiri Return the current element
     */
    public function current()
    {
      return current($this->KasaMuhasebeSablonuSatiri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KasaMuhasebeSablonuSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KasaMuhasebeSablonuSatiri);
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
      reset($this->KasaMuhasebeSablonuSatiri);
    }

    /**
     * Countable implementation
     *
     * @return KasaMuhasebeSablonuSatiri Return count of elements
     */
    public function count()
    {
      return count($this->KasaMuhasebeSablonuSatiri);
    }

}
