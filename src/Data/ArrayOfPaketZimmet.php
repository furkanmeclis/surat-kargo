<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfPaketZimmet implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var PaketZimmet[] $PaketZimmet
     */
    protected $PaketZimmet = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return PaketZimmet[]
     */
    public function getPaketZimmet()
    {
      return $this->PaketZimmet;
    }

    /**
     * @param PaketZimmet[] $PaketZimmet
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfPaketZimmet
     */
    public function setPaketZimmet(array $PaketZimmet = null)
    {
      $this->PaketZimmet = $PaketZimmet;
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
      return isset($this->PaketZimmet[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return PaketZimmet
     */
    public function offsetGet($offset)
    {
      return $this->PaketZimmet[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param PaketZimmet $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->PaketZimmet[] = $value;
      } else {
        $this->PaketZimmet[$offset] = $value;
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
      unset($this->PaketZimmet[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return PaketZimmet Return the current element
     */
    public function current()
    {
      return current($this->PaketZimmet);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->PaketZimmet);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->PaketZimmet);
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
      reset($this->PaketZimmet);
    }

    /**
     * Countable implementation
     *
     * @return PaketZimmet Return count of elements
     */
    public function count()
    {
      return count($this->PaketZimmet);
    }

}
