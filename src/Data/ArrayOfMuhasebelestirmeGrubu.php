<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfMuhasebelestirmeGrubu implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var MuhasebelestirmeGrubu[] $MuhasebelestirmeGrubu
     */
    protected $MuhasebelestirmeGrubu = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return MuhasebelestirmeGrubu[]
     */
    public function getMuhasebelestirmeGrubu()
    {
      return $this->MuhasebelestirmeGrubu;
    }

    /**
     * @param MuhasebelestirmeGrubu[] $MuhasebelestirmeGrubu
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfMuhasebelestirmeGrubu
     */
    public function setMuhasebelestirmeGrubu(array $MuhasebelestirmeGrubu = null)
    {
      $this->MuhasebelestirmeGrubu = $MuhasebelestirmeGrubu;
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
      return isset($this->MuhasebelestirmeGrubu[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return MuhasebelestirmeGrubu
     */
    public function offsetGet($offset)
    {
      return $this->MuhasebelestirmeGrubu[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param MuhasebelestirmeGrubu $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->MuhasebelestirmeGrubu[] = $value;
      } else {
        $this->MuhasebelestirmeGrubu[$offset] = $value;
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
      unset($this->MuhasebelestirmeGrubu[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return MuhasebelestirmeGrubu Return the current element
     */
    public function current()
    {
      return current($this->MuhasebelestirmeGrubu);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->MuhasebelestirmeGrubu);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->MuhasebelestirmeGrubu);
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
      reset($this->MuhasebelestirmeGrubu);
    }

    /**
     * Countable implementation
     *
     * @return MuhasebelestirmeGrubu Return count of elements
     */
    public function count()
    {
      return count($this->MuhasebelestirmeGrubu);
    }

}
