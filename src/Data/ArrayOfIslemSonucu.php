<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfIslemSonucu implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var IslemSonucu[] $IslemSonucu
     */
    protected $IslemSonucu = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return IslemSonucu[]
     */
    public function getIslemSonucu()
    {
      return $this->IslemSonucu;
    }

    /**
     * @param IslemSonucu[] $IslemSonucu
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfIslemSonucu
     */
    public function setIslemSonucu(array $IslemSonucu = null)
    {
      $this->IslemSonucu = $IslemSonucu;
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
      return isset($this->IslemSonucu[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return IslemSonucu
     */
    public function offsetGet($offset)
    {
      return $this->IslemSonucu[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param IslemSonucu $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->IslemSonucu[] = $value;
      } else {
        $this->IslemSonucu[$offset] = $value;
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
      unset($this->IslemSonucu[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return IslemSonucu Return the current element
     */
    public function current()
    {
      return current($this->IslemSonucu);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->IslemSonucu);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->IslemSonucu);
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
      reset($this->IslemSonucu);
    }

    /**
     * Countable implementation
     *
     * @return IslemSonucu Return count of elements
     */
    public function count()
    {
      return count($this->IslemSonucu);
    }

}
