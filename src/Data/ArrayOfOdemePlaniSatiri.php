<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfOdemePlaniSatiri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var OdemePlaniSatiri[] $OdemePlaniSatiri
     */
    protected $OdemePlaniSatiri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return OdemePlaniSatiri[]
     */
    public function getOdemePlaniSatiri()
    {
      return $this->OdemePlaniSatiri;
    }

    /**
     * @param OdemePlaniSatiri[] $OdemePlaniSatiri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfOdemePlaniSatiri
     */
    public function setOdemePlaniSatiri(array $OdemePlaniSatiri = null)
    {
      $this->OdemePlaniSatiri = $OdemePlaniSatiri;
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
      return isset($this->OdemePlaniSatiri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return OdemePlaniSatiri
     */
    public function offsetGet($offset)
    {
      return $this->OdemePlaniSatiri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param OdemePlaniSatiri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->OdemePlaniSatiri[] = $value;
      } else {
        $this->OdemePlaniSatiri[$offset] = $value;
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
      unset($this->OdemePlaniSatiri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return OdemePlaniSatiri Return the current element
     */
    public function current()
    {
      return current($this->OdemePlaniSatiri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->OdemePlaniSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->OdemePlaniSatiri);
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
      reset($this->OdemePlaniSatiri);
    }

    /**
     * Countable implementation
     *
     * @return OdemePlaniSatiri Return count of elements
     */
    public function count()
    {
      return count($this->OdemePlaniSatiri);
    }

}
